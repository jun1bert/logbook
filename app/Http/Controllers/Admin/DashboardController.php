<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Services\SiasService;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $locations = Location::query()
            ->where('is_active', true)
            ->when(
                ! $user->isSuperAdmin(),
                fn ($query) => $query->where(
                    'id',
                    $user->location_id
                )
            )
            ->orderBy('name')
            ->get();

        $validated = $request->validate([
            'location' => ['nullable', 'integer'],
            'visit_from' => ['nullable', 'date_format:Y-m-d'],
            'visit_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:visit_from'],
        ], attributes: [
            'visit_from' => 'start date',
            'visit_to' => 'end date',
        ]);

        $selectedLocation = $validated['location'] ?? null;

        if (! $user->isSuperAdmin()) {
            $selectedLocation = $user->location_id;
        }

        if ($selectedLocation !== null) {
            abort_unless(
                $locations->contains(
                    'id',
                    (int) $selectedLocation
                ),
                403
            );
        }

        $visibleLocations = $locations->filter(
            fn ($location) => $selectedLocation === null
                || $location->id === (int) $selectedLocation
        );

        $visitFrom = $validated['visit_from'] ?? null;
        $visitTo = $validated['visit_to'] ?? null;

        $visits = $this->visits()
            ->whereIn('visit_concerns.location_id', $visibleLocations->modelKeys())
            ->when($visitFrom, fn ($query) => $query->whereDate('visit_concerns.visited_at', '>=', $visitFrom))
            ->when($visitTo, fn ($query) => $query->whereDate('visit_concerns.visited_at', '<=', $visitTo));

        $visitTotals = (clone $visits)
            ->select('concern_categories.name as concern')
            ->selectRaw('count(*) as visit_count')
            ->groupBy('concern_categories.id', 'concern_categories.name')
            ->orderByDesc('visit_count')
            ->orderBy('concern_categories.name')
            ->orderBy('concern_categories.id')
            ->get();

        $visitLogs = $visits
            ->select($this->visitColumns())
            ->orderByDesc('visit_concerns.visited_at')
            ->orderByDesc('visit_concerns.id')
            ->paginate(10, pageName: 'visit_page')
            ->appends($validated)
            ->fragment('visit-logs-title');

        $uconnectTotals = $visitTotals->whereNotNull('concern')->values();
        $purposeTotals = collect([
            (object) ['concern' => 'eLab usage', 'visit_count' => $visitTotals->whereNull('concern')->sum('visit_count')],
            (object) ['concern' => 'UConnect concerns', 'visit_count' => $uconnectTotals->sum('visit_count')],
        ]);

        return view('admin.dashboard', compact(
            'locations',
            'selectedLocation',
            'visitFrom',
            'visitTo',
            'purposeTotals',
            'uconnectTotals',
            'visitLogs',
        ));
    }

    public function visitDetails(Request $request, int $visit, SiasService $sias): JsonResponse
    {
        $user = $request->user();
        $record = $this->visits()
            ->where('visit_concerns.id', $visit)
            ->when(! $user->isSuperAdmin(), fn (Builder $query) => $query->where('visit_concerns.location_id', $user->location_id))
            ->select($this->visitColumns())
            ->addSelect('visit_concerns.sias_id')
            ->first();

        abort_if($record === null, 404);

        $student = null;
        $studentMessage = 'Student details are unavailable for this visit.';

        if ($record->id_number !== null) {
            try {
                $siasId = $record->sias_id;
                if ($siasId === null) {
                    $lookup = $sias->findStudent($record->id_number);
                    $siasId = (string) ($lookup['code'] ?? '') === $record->id_number ? ($lookup['id'] ?? null) : null;
                }

                $siasId = filter_var($siasId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($siasId !== false) {
                    $student = collect($sias->findStudents([$siasId]))->first(
                        fn (mixed $profile): bool => is_array($profile)
                            && (string) ($profile['code'] ?? '') === $record->id_number
                    );
                }
            } catch (ConnectionException|RequestException) {
                $studentMessage = 'SIAS is currently unavailable. Please try again later.';
            }
        }

        $record->visited_at = Carbon::parse($record->visited_at)->format('M j, Y g:i A');

        return response()->json([
            'visit' => Arr::except((array) $record, ['id', 'sias_id']),
            'student' => $student === null ? null : Arr::only($student, ['name', 'college', 'course']),
            'student_message' => $student === null ? $studentMessage : null,
        ])->header('Cache-Control', 'no-store, private');
    }

    private function visits(): Builder
    {
        return DB::table('visit_concerns')
            ->join('locations', 'locations.id', '=', 'visit_concerns.location_id')
            ->leftJoin('concern_categories', 'concern_categories.id', '=', 'visit_concerns.concern_category_id')
            ->where('locations.is_active', true);
    }

    /**
     * @return list<string>
     */
    private function visitColumns(): array
    {
        return [
            'visit_concerns.id',
            'visit_concerns.id_number',
            'visit_concerns.visited_at',
            'visit_concerns.details',
            'locations.name as location',
            'concern_categories.name as concern',
        ];
    }
}

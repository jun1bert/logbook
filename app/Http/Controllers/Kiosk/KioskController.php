<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\ConcernCategory;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KioskController extends Controller
{
    public function select(): View
    {
        $locations = Location::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug', 'description', 'allow_computer_usage']);

        return view('kiosk.select', compact('locations'));
    }

    public function index(string $slug): View
    {
        $location = $this->activeLocation($slug);
        $concerns = $location->allow_uconnect
            ? ConcernCategory::query()->active()->ordered()->get()
            : collect();

        return view('kiosk.index', compact('location', 'concerns'));
    }

    public function storeVisit(Request $request, string $slug): JsonResponse
    {
        $location = $this->activeLocation($slug);
        $validated = $request->validate([
            'visit_token' => ['required', 'string', 'size:40'],
            'purpose' => ['required', 'in:computer,uconnect'],
            'concern_category_id' => ['required_if:purpose,uconnect', 'nullable', 'integer'],
            'details' => ['nullable', 'string', 'max:1000'],
        ]);
        $student = $request->session()->get('verified_student');

        if (! $student || ($student['visit_token'] ?? null) !== $validated['visit_token']
            || ($student['location_slug'] ?? null) !== $slug || $student['verified_at'] <= now()->subMinutes(10)->timestamp) {
            return response()->json(['message' => 'Please verify your Student ID again to record a visit.'], 409);
        }

        $usesComputer = $validated['purpose'] === 'computer';

        if (($usesComputer && ! $location->allow_computer_usage) || (! $usesComputer && ! $location->allow_uconnect)) {
            throw ValidationException::withMessages(['purpose' => 'This purpose is unavailable at this kiosk.']);
        }

        $concern = null;
        if (! $usesComputer) {
            $concern = ConcernCategory::query()->active()->find($validated['concern_category_id']);

            if (! $concern) {
                throw ValidationException::withMessages(['concern_category_id' => 'Select an active concern category.']);
            }

            if ($concern->requires_details && blank($validated['details'] ?? null)) {
                throw ValidationException::withMessages(['details' => 'Enter details for the selected concern.']);
            }
        }

        DB::table('visit_concerns')->insert([
            'location_id' => $location->id,
            'id_number' => $student['code'],
            'sias_id' => $student['sias_id'] ?? null,
            'concern_category_id' => $concern?->id,
            'details' => $concern?->requires_details ? $validated['details'] : null,
            'visited_at' => now(),
        ]);
        $request->session()->forget('verified_student');

        return response()->json(['message' => 'Visit recorded successfully.'], 201);
    }

    private function activeLocation(string $slug): Location
    {
        return Location::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

    }
}

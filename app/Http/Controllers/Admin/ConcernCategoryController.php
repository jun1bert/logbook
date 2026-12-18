<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConcernCategoryRequest;
use App\Http\Requests\UpdateConcernCategoryRequest;
use App\Models\ConcernCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConcernCategoryController extends Controller
{
    /**
     * Display concern categories.
     */
    public function index(Request $request): View
    {
        $this->authorizeAdministrator($request);

        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],

            'status' => [
                'nullable',
                'in:active,inactive',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? '';

        $stats = [
            'total' => ConcernCategory::count(),

            'active' => ConcernCategory::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => ConcernCategory::query()
                ->where('is_active', false)
                ->count(),

            'requires_details' => ConcernCategory::query()
                ->where('requires_details', true)
                ->count(),
        ];

        $concerns = ConcernCategory::query()

            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($subQuery) use ($search) {

                    $subQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");

                });

            })

            ->when($status !== '', function ($query) use ($status) {

                $query->where(
                    'is_active',
                    $status === 'active'
                );

            })

            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.concerns.index',
            compact(
                'concerns',
                'stats',
                'search',
                'status'
            )
        );
    }

    /**
     * Display the create form.
     */
    public function create(Request $request): View
    {
        $this->authorizeAdministrator($request);

        $nextOrder = min(
            9999,
            ((int) ConcernCategory::max('sort_order')) + 10
        );

        $concern = new ConcernCategory([
            'requires_details' => false,
            'sort_order' => $nextOrder,
            'is_active' => true,
        ]);

        return view(
            'admin.concerns.create',
            compact('concern')
        );
    }

    /**
     * Store a new concern category.
     */
    public function store(
        StoreConcernCategoryRequest $request
    ): RedirectResponse
    {
        $concern = ConcernCategory::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.concerns.index')
            ->with(
                'success',
                "{$concern->name} was created successfully."
            );
    }

    /**
     * Display the edit form.
     */
    public function edit(
        Request $request,
        ConcernCategory $concern
    ): View
    {
        $this->authorizeAdministrator($request);

        return view(
            'admin.concerns.edit',
            compact('concern')
        );
    }

    /**
     * Update an existing category.
     */
    public function update(
        UpdateConcernCategoryRequest $request,
        ConcernCategory $concern
    ): RedirectResponse
    {
        $updated = DB::transaction(function () use ($request, $concern) {

            $categories = ConcernCategory::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $current = $categories->firstWhere(
                'id',
                $concern->id
            );

            abort_unless($current, 404);

            if (
                $current->is_active
                && !$request->boolean('is_active')
                && $categories->where('is_active', true)->count() <= 1
            ) {
                return false;
            }

            $current->update(
                $request->validated()
            );

            return true;
        });

        if (!$updated) {
            return back()
                ->withInput()
                ->withErrors([
                    'is_active' =>
                        'At least one concern category must remain active.',
                ]);
        }

        return redirect()
            ->route('admin.concerns.index')
            ->with(
                'success',
                "{$request->validated('name')} was updated successfully."
            );
    }

    /**
     * Activate or deactivate a category.
     */
    public function toggleStatus(
        Request $request,
        ConcernCategory $concern
    ): RedirectResponse
    {
        $this->authorizeAdministrator($request);

        $validated = $request->validate([
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        $newStatus = (bool) $validated['is_active'];

        $updated = DB::transaction(function () use ($concern, $newStatus) {

            $categories = ConcernCategory::query()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $current = $categories->firstWhere(
                'id',
                $concern->id
            );

            abort_unless($current, 404);

            if (
                $current->is_active
                && !$newStatus
                && $categories->where('is_active', true)->count() <= 1
            ) {
                return false;
            }

            $current->update([
                'is_active' => $newStatus,
            ]);

            return true;
        });

        if (!$updated) {
            return back()->with(
                'error',
                'At least one concern category must remain active.'
            );
        }

        $status = $newStatus
            ? 'activated'
            : 'deactivated';

        return back()->with(
            'success',
            "{$concern->name} was {$status} successfully."
        );
    }

    /**
     * Restrict access to active super administrators.
     */
    private function authorizeAdministrator(
        Request $request
    ): void
    {
        abort_unless(
            $request->user()
            && $request->user()->is_active
            && $request->user()->isSuperAdmin(),
            403
        );
    }
}

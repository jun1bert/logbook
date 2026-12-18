<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    /**
     * Display all locations.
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
            'total' => Location::count(),

            'active' => Location::query()
                ->where('is_active', true)
                ->count(),

            'inactive' => Location::query()
                ->where('is_active', false)
                ->count(),
        ];

        $locations = Location::query()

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

            ->withCount('users')

            ->orderByDesc('is_active')
            ->orderBy('name')

            ->paginate(10)
            ->withQueryString();

        return view('admin.locations.index', compact(
            'locations',
            'stats',
            'search',
            'status'
        ));
    }

    /**
     * Show the create location form.
     */
    public function create(Request $request): View
    {
        $this->authorizeAdministrator($request);

        $location = new Location([
            'allow_computer_usage' => true,
            'allow_uconnect' => true,
            'is_active' => true,
        ]);

        return view(
            'admin.locations.create',
            compact('location')
        );
    }

    /**
     * Store a newly created location.
     */
    public function store(
        StoreLocationRequest $request
    ): RedirectResponse
    {
        $location = Location::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                "{$location->name} was created successfully."
            );
    }

    /**
     * Show the edit location form.
     */
    public function edit(
        Request $request,
        Location $location
    ): View
    {
        $this->authorizeAdministrator($request);

        return view(
            'admin.locations.edit',
            compact('location')
        );
    }

    /**
     * Update an existing location.
     */
    public function update(
        UpdateLocationRequest $request,
        Location $location
    ): RedirectResponse
    {
        $data = $request->validated();

        // Prevent deactivation while active users
        // are still assigned to this location.

        if (
            !$request->boolean('is_active')
            && $location->users()
                ->where('is_active', true)
                ->exists()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'is_active' =>
                        'This location has active assigned users. Reassign or deactivate those users first.',
                ]);
        }

        // The slug is deliberately excluded.
        // Existing kiosk URLs remain unchanged.

        $location->update($data);

        return redirect()
            ->route('admin.locations.index')
            ->with(
                'success',
                "{$location->name} was updated successfully."
            );
    }

    /**
     * Activate or deactivate a location.
     */
    public function toggleStatus(
        Request $request,
        Location $location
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

        if (
            $newStatus
            && !$location->allow_computer_usage
            && !$location->allow_uconnect
        ) {
            return back()->with(
                'error',
                'Enable at least one service before activating this location.'
            );
        }

        if (
            !$newStatus
            && $location->users()
                ->where('is_active', true)
                ->exists()
        ) {
            return back()->with(
                'error',
                'This location has active assigned users. Reassign or deactivate those users first.'
            );
        }

        $location->update([
            'is_active' => $newStatus,
        ]);

        $status = $newStatus
            ? 'activated'
            : 'deactivated';

        return back()->with(
            'success',
            "{$location->name} was {$status} successfully."
        );
    }

    /**
     * Ensure only active super administrators
     * can manage locations.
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

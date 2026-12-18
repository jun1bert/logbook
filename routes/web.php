
<?php

use App\Http\Controllers\Admin\ConcernCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Kiosk\KioskController;
use App\Http\Controllers\Kiosk\StudentLookupController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [KioskController::class, 'select'])->name('home');

Route::get('/kiosk/{slug}', [
    KioskController::class,
    'index',
])->name('kiosk.index');

Route::post('/kiosk/student/lookup', StudentLookupController::class)
    ->middleware('throttle:10,1')
    ->block(20)
    ->name('kiosk.student.lookup');

Route::post('/kiosk/{slug}/visits', [KioskController::class, 'storeVisit'])
    ->block()
    ->name('kiosk.visits.store');

/*
|--------------------------------------------------------------------------
| Dashboard Redirect
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    return redirect()->route('admin.dashboard');

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Administrative Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware([
        'auth',
        'role:super_admin,location_admin,staff',
    ])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

        Route::get('/visits/{visit}', [DashboardController::class, 'visitDetails'])
            ->whereNumber('visit')
            ->name('visits.show');

        /*
        |--------------------------------------------------------------------------
        | Super Administrator Management
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:super_admin')
            ->group(function () {

                Route::resource(
                    'locations',
                    LocationController::class
                )->only([
                    'index',
                    'create',
                    'store',
                    'edit',
                    'update',
                ]);

                Route::patch(
                    '/locations/{location}/status',
                    [
                        LocationController::class,
                        'toggleStatus',
                    ]
                )->name('locations.status');

                /*
                |--------------------------------------------------------------------------
                | Concern Category Management
                |--------------------------------------------------------------------------
                */

                Route::resource(
                    'concerns',
                    ConcernCategoryController::class
                )->only([
                    'index',
                    'create',
                    'store',
                    'edit',
                    'update',
                ]);

                Route::patch(
                    '/concerns/{concern}/status',
                    [
                        ConcernCategoryController::class,
                        'toggleStatus',
                    ]
                )->name('concerns.status');

            });

    });

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:super_admin,location_admin,staff',
])->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->middleware('role:location_admin,staff')
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';

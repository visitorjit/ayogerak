<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PengajuanMitraController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard User
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Pengajuan Mitra
    |--------------------------------------------------------------------------
    */

    Route::get('/mitra/daftar', [PengajuanMitraController::class, 'create'])
        ->name('mitra.create');

    Route::post('/mitra/daftar', [PengajuanMitraController::class, 'store'])
        ->name('mitra.store');

    /*
    |--------------------------------------------------------------------------
    | Lapangan User
    |--------------------------------------------------------------------------
    */

    Route::get('/lapangans', [LapanganController::class, 'index'])
        ->name('lapangans.index');

    /*
    |--------------------------------------------------------------------------
    | Jadwal User
    |--------------------------------------------------------------------------
    */

    Route::get('/jadwal-olahraga', [JadwalController::class, 'index'])
        ->name('jadwals.index');

    Route::post('/jadwal-olahraga/{id}/booking', [JadwalController::class, 'booking'])
        ->name('jadwals.booking');

    /*
    |--------------------------------------------------------------------------
    | Booking User
    |--------------------------------------------------------------------------
    */

    Route::get('/bookings', [BookingController::class, 'index'])
        ->name('bookings.index');

    Route::post('/bookings/{id}/upload-payment', [BookingController::class, 'uploadPayment'])
        ->name('bookings.uploadPayment');

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard Admin
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        /*
        |--------------------------------------------------------------------------
        | Monitoring Booking & Revenue
        |--------------------------------------------------------------------------
        */

        Route::get('/bookings', [AdminController::class, 'bookings'])
            ->name('admin.bookings');

        Route::get('/revenue', [AdminController::class, 'revenue'])
            ->name('admin.revenue');

        /*
        |--------------------------------------------------------------------------
        | Kelola User
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [AdminController::class, 'users'])
            ->name('admin.users');

        Route::put('/users/{id}/make-admin', [AdminController::class, 'makeAdmin'])
            ->name('admin.makeAdmin');

        Route::put('/users/{id}/remove-admin', [AdminController::class, 'removeAdmin'])
            ->name('admin.removeAdmin');

        Route::put('/users/{id}/make-owner', [AdminController::class, 'makeOwner'])
            ->name('admin.makeOwner');

        Route::put('/users/{id}/remove-owner', [AdminController::class, 'removeOwner'])
            ->name('admin.removeOwner');

        /*
        |--------------------------------------------------------------------------
        | Kelola Lapangan Admin
        |--------------------------------------------------------------------------
        */

        Route::get('/lapangans', [AdminController::class, 'lapangans'])
            ->name('admin.lapangans');

        Route::get('/lapangans/create', [AdminController::class, 'createLapangan'])
            ->name('admin.lapangans.create');

        Route::post('/lapangans', [AdminController::class, 'storeLapangan'])
            ->name('admin.lapangans.store');

        Route::get('/lapangans/{id}/edit', [AdminController::class, 'editLapangan'])
            ->name('admin.lapangans.edit');

        Route::put('/lapangans/{id}', [AdminController::class, 'updateLapangan'])
            ->name('admin.lapangans.update');

        Route::delete('/lapangans/{id}', [AdminController::class, 'deleteLapangan'])
            ->name('admin.lapangans.delete');

        /*
        |--------------------------------------------------------------------------
        | Pengajuan Mitra
        |--------------------------------------------------------------------------
        */

        Route::get('/pengajuan-mitra', [PengajuanMitraController::class, 'index'])
            ->name('admin.mitra.index');

        Route::put('/pengajuan-mitra/{id}/approve', [PengajuanMitraController::class, 'approve'])
            ->name('admin.mitra.approve');

        Route::put('/pengajuan-mitra/{id}/reject', [PengajuanMitraController::class, 'reject'])
            ->name('admin.mitra.reject');
    });

/*
|--------------------------------------------------------------------------
| Owner Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'owner'])
    ->prefix('owner')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard Owner
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [OwnerController::class, 'dashboard'])
            ->name('owner.dashboard');

        /*
        |--------------------------------------------------------------------------
        | Kelola Lapangan Owner
        |--------------------------------------------------------------------------
        */

        Route::get('/lapangans', [OwnerController::class, 'lapangans'])
            ->name('owner.lapangans');

        Route::get('/lapangans/create', [OwnerController::class, 'createLapangan'])
            ->name('owner.lapangans.create');

        Route::post('/lapangans', [OwnerController::class, 'storeLapangan'])
            ->name('owner.lapangans.store');

        Route::get('/lapangans/{id}/edit', [OwnerController::class, 'editLapangan'])
            ->name('owner.lapangans.edit');

        Route::put('/lapangans/{id}', [OwnerController::class, 'updateLapangan'])
            ->name('owner.lapangans.update');

        Route::delete('/lapangans/{id}', [OwnerController::class, 'deleteLapangan'])
            ->name('owner.lapangans.delete');

        /*
        |--------------------------------------------------------------------------
        | Kelola Jadwal Owner
        |--------------------------------------------------------------------------
        */

        Route::get('/jadwals', [OwnerController::class, 'jadwals'])
            ->name('owner.jadwals');

        Route::get('/jadwals/create', [OwnerController::class, 'createJadwal'])
            ->name('owner.jadwals.create');

        Route::post('/jadwals', [OwnerController::class, 'storeJadwal'])
            ->name('owner.jadwals.store');

        Route::get('/jadwals/{id}/edit', [OwnerController::class, 'editJadwal'])
            ->name('owner.jadwals.edit');

        Route::put('/jadwals/{id}', [OwnerController::class, 'updateJadwal'])
            ->name('owner.jadwals.update');

        Route::delete('/jadwals/{id}', [OwnerController::class, 'deleteJadwal'])
            ->name('owner.jadwals.delete');

        /*
        |--------------------------------------------------------------------------
        | Booking Owner
        |--------------------------------------------------------------------------
        */

        Route::get('/bookings', [OwnerController::class, 'bookings'])
            ->name('owner.bookings');

        Route::put('/bookings/{id}/approve', [OwnerController::class, 'approveBooking'])
            ->name('owner.bookings.approve');

        Route::put('/bookings/{id}/reject', [OwnerController::class, 'rejectBooking'])
            ->name('owner.bookings.reject');
    });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
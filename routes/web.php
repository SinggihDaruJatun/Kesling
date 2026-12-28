<?php

use App\Http\Controllers\{
    CorrectiveActionController,
    DashboardController,
    DeviceController,
    InstrumentController,
    MeasurementController,
    MeasurementScheduleController,
    ProfileController,
    ReportController,
    RoomController,
    UserController,
    WardController,
    WardStandardController
};
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart');
    Route::get('/api/wards/{ward}/rooms', [RoomController::class, 'getByWard'])->name('api.rooms.by-ward');

    // --- Petugas & Admin: input data. HARUS didefinisikan sebelum resource 'show'
    // agar /measurements/create tidak tertangkap oleh /measurements/{measurement}.
    Route::middleware('role:petugas,admin')->group(function () {
        Route::resource('measurements', MeasurementController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);
    });

    // --- Semua peran: baca
    Route::resource('measurements', MeasurementController::class)->only(['index', 'show']);
    Route::get('/measurements/{measurement}/pdf', [ReportController::class, 'measurement'])
        ->name('measurements.pdf');
    Route::get('/corrective-actions', [CorrectiveActionController::class, 'index'])
        ->name('corrective-actions.index');

    // --- Laporan & ekspor
    Route::middleware('role:admin,verifikator,manajemen')->group(function () {
        Route::get('/measurements-export', [MeasurementController::class, 'export'])
            ->name('measurements.export');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    });

    // --- Verifikator & Admin
    Route::middleware('role:verifikator,admin')->group(function () {
        Route::post('/measurements/{measurement}/verify', [MeasurementController::class, 'verify'])
            ->name('measurements.verify');
        Route::post('/measurements/{measurement}/reject', [MeasurementController::class, 'reject'])
            ->name('measurements.reject');
    });

    // --- Tindak lanjut: petugas, verifikator, admin
    Route::middleware('role:petugas,verifikator,admin')->group(function () {
        Route::patch('/corrective-actions/{corrective_action}', [CorrectiveActionController::class, 'update'])
            ->name('corrective-actions.update');
    });

    // --- Admin: master data, standar, alat, jadwal, pengguna
    Route::middleware('role:admin')->group(function () {
        Route::resource('wards', WardController::class);
        Route::post('/wards/{ward}/standards', [WardStandardController::class, 'store'])
            ->name('wards.standards.store');
        Route::resource('rooms', RoomController::class)->except(['show']);
        Route::resource('instruments', InstrumentController::class)->except(['show']);
        Route::resource('devices', DeviceController::class)->except(['show']);
        Route::resource('schedules', MeasurementScheduleController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

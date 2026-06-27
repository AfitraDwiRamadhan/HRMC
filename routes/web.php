<?php

use App\Http\Controllers\HospitalController;
use App\Http\Controllers\ApotekerController;
use App\Http\Controllers\MedisController;
use App\Http\Controllers\PetinggiController;
use Illuminate\Support\Facades\Route;

// =====================
// AREA PUBLIK
// =====================
Route::get('/', [HospitalController::class, 'index']);
Route::get('/obat', [HospitalController::class, 'obat']);
Route::get('/janji', [HospitalController::class, 'janjiForm']);
Route::post('/janji', [HospitalController::class, 'janjiStore']);
Route::get('/pesan-obat', [HospitalController::class, 'pesanObatForm']);
Route::post('/pesan-obat', [HospitalController::class, 'pesanObatStore']);
Route::get('/kesan-pesan', [HospitalController::class, 'kesanPesanPage']);
Route::post('/kesan-pesan', [HospitalController::class, 'kesanPesanStore']);
Route::get('/anggota', [HospitalController::class, 'anggota']);
Route::get('/dokumentasi', [HospitalController::class, 'dokumentasi']);
Route::get('/struktur', [HospitalController::class, 'struktur']);
Route::get('/daftar', [HospitalController::class, 'daftarForm']);
Route::post('/daftar', [HospitalController::class, 'daftarStore']);

// =====================
// AUTH
// =====================
Route::get('/login', [HospitalController::class, 'showLogin'])->name('login');
Route::post('/login', [HospitalController::class, 'login']);
Route::post('/logout', [HospitalController::class, 'logout'])->name('logout');

// =====================
// DASHBOARD INTERNAL (protected)
// =====================
Route::middleware(['auth'])->group(function () {
    // Redirect to appropriate dashboard based on role
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        return match($role) {
            'tenaga_medis' => redirect('/dashboard/medis'),
            'apoteker' => redirect('/dashboard/apoteker'),
            'petinggi' => redirect('/dashboard/petinggi'),
            default => abort(403),
        };
    });

    // Medical Staff Dashboard
    Route::middleware(['role:tenaga_medis,apoteker,petinggi'])->group(function () {
        Route::prefix('/dashboard/medis')->group(function () {
            Route::get('/', [MedisController::class, 'dashboard'])->name('medis.dashboard');
            Route::get('/jadwal', [MedisController::class, 'jadwal'])->name('medis.jadwal');
            Route::get('/handbook', [MedisController::class, 'handbook'])->name('medis.handbook');
            Route::get('/ujian', [MedisController::class, 'ujian'])->name('medis.ujian');
            Route::get('/profile', [MedisController::class, 'profile'])->name('medis.profile');
        });
    });

    // Pharmacy Dashboard
    Route::middleware(['role:apoteker'])->group(function () {
        Route::prefix('/dashboard/apoteker')->group(function () {
            Route::get('/', [ApotekerController::class, 'dashboard'])->name('apoteker.dashboard');
            Route::get('/orders', [ApotekerController::class, 'orders'])->name('apoteker.orders');
            Route::get('/inventory', [ApotekerController::class, 'inventory'])->name('apoteker.inventory');
            Route::get('/analytics', [ApotekerController::class, 'analytics'])->name('apoteker.analytics');
            Route::get('/export-sales', [ApotekerController::class, 'exportSales'])->name('apoteker.exportSales');
            Route::post('/orders/{id}', [ApotekerController::class, 'updateOrder'])->name('apoteker.updateOrder');
            Route::post('/inventory/{id}', [ApotekerController::class, 'updateStock'])->name('apoteker.updateStock');
        });
    });

    // Management Dashboard
    Route::middleware(['role:petinggi'])->group(function () {
        Route::prefix('/dashboard/petinggi')->group(function () {
            Route::get('/', [PetinggiController::class, 'dashboard'])->name('petinggi.dashboard');
            Route::get('/staff', [PetinggiController::class, 'staff'])->name('petinggi.staff');
            Route::get('/staff/create', [PetinggiController::class, 'staffCreate'])->name('petinggi.staffCreate');
            Route::post('/staff', [PetinggiController::class, 'staffStore'])->name('petinggi.staffStore');
            Route::get('/schedules', [PetinggiController::class, 'schedules'])->name('petinggi.schedules');
            Route::post('/schedules', [PetinggiController::class, 'scheduleStore'])->name('petinggi.scheduleStore');
            Route::get('/reports', [PetinggiController::class, 'reports'])->name('petinggi.reports');
            Route::get('/public-content', [PetinggiController::class, 'publicContent'])->name('petinggi.publicContent');
        });
    });
});

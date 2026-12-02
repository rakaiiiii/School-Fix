<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

// Public & Auth
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/workspace', [HomeController::class, 'workspace'])->name('workspace');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Pelapor (Guru, Siswa) & PJ Ruangan
    Route::get('/ruangan-saya', [LocationController::class, 'myRooms'])->name('my-rooms.index');
    Route::get('/laporan-saya', [ReportController::class, 'myReports'])->name('reports.mine');
    Route::get('/laporan/buat', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}/lacak', [ReportController::class, 'track'])->name('reports.track');
    Route::view('/panduan-pelaporan', 'reports.guide')->name('reports.guide');

    // Admin Sarpras
    Route::middleware('role:admin_sarpras,admin_sistem')->group(function (): void {
        Route::get('/ringkasan', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/ringkasan/ekspor', [DashboardController::class, 'export'])->name('dashboard.export');

        Route::get('/lokasi', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/lokasi/gedung', [LocationController::class, 'storeBuilding'])->name('locations.buildings.store');
        Route::put('/lokasi/gedung/{building}', [LocationController::class, 'updateBuilding'])->name('locations.buildings.update');
        Route::post('/lokasi/ruangan', [LocationController::class, 'storeRoom'])->name('locations.rooms.store');
        Route::put('/lokasi/ruangan/{room}', [LocationController::class, 'updateRoom'])->name('locations.rooms.update');
        Route::post('/lokasi/rayon', [LocationController::class, 'storeRayon'])->name('locations.rayons.store');

        Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
        Route::post('/katalog/item', [CatalogController::class, 'storeItem'])->name('catalog.items.store');
        Route::post('/katalog/kategori', [CatalogController::class, 'storeCategory'])->name('catalog.categories.store');

        Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventaris/ekspor', [InventoryController::class, 'export'])->name('inventory.export');
        Route::post('/inventaris/sarana', [InventoryController::class, 'storeSarana'])->name('inventory.sarana.store');
        Route::post('/inventaris/prasarana', [InventoryController::class, 'storePrasarana'])->name('inventory.prasarana.store');
        Route::get('/inventaris/{asset}', [InventoryController::class, 'show'])->name('inventory.show');
        Route::put('/inventaris/{asset}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::post('/inventaris/{asset}/mutasi', [InventoryController::class, 'mutate'])->name('inventory.mutate');

        Route::get('/antrean-laporan', [ReportController::class, 'queue'])->name('reports.queue');
        Route::get('/antrean-laporan/ekspor', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/antrean-laporan/{report}/verifikasi', [ReportController::class, 'verifyForm'])->name('reports.verify');
        Route::post('/antrean-laporan/{report}/verifikasi', [ReportController::class, 'verifyStore'])->name('reports.verify.store');
        Route::post('/antrean-laporan/{report}/tolak', [ReportController::class, 'reject'])->name('reports.reject');
        Route::get('/antrean-laporan/{report}/penyelesaian', [ReportController::class, 'completeForm'])->name('reports.complete');
        Route::post('/antrean-laporan/{report}/penyelesaian', [ReportController::class, 'completeStore'])->name('reports.complete.store');

        Route::post('/pembelian', [ProcurementController::class, 'storePurchase'])->name('purchases.store');
        Route::get('/pembelian/{purchase}/penerimaan', [ProcurementController::class, 'receiveForm'])->name('purchases.receive');
        Route::post('/pembelian/{purchase}/penerimaan', [ProcurementController::class, 'receiveStore'])->name('purchases.receive.store');
    });

    // Pembelian & Persetujuan (Admin Sarpras + Pimpinan)
    Route::middleware('role:admin_sarpras,pimpinan,admin_sistem')->group(function (): void {
        Route::get('/pembelian', [ProcurementController::class, 'purchases'])->name('purchases.index');
    });

    Route::middleware('role:pimpinan,admin_sistem')->group(function (): void {
        Route::get('/persetujuan', [ProcurementController::class, 'approvals'])->name('approvals.index');
        Route::post('/persetujuan/{decision}/putuskan', [ProcurementController::class, 'decide'])->name('approvals.decide');
    });

    // Petugas
    Route::middleware('role:petugas,admin_sistem')->group(function (): void {
        Route::get('/pekerjaan', [TechnicianController::class, 'index'])->name('tasks.index');
        Route::post('/pekerjaan/{assignment}', [TechnicianController::class, 'update'])->name('tasks.update');
    });

    // Admin Sistem
    Route::middleware('role:admin_sistem')->group(function (): void {
        Route::get('/pengguna', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('/pengguna/{user}/toggle', [UserManagementController::class, 'toggle'])->name('users.toggle');
        Route::get('/pengaturan', [UserManagementController::class, 'settings'])->name('settings.index');
    });
});

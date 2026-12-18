<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ComplaintController as AdminComplaintController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\InfoController as AdminInfoController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PotentialController as AdminPotentialController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\StatController as AdminStatController;
use App\Http\Controllers\Admin\StructureController as AdminStructureController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PotentialController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StructureController;
use App\Http\Controllers\TransparencyController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [PageController::class, 'index'])->name('pages.profile');
Route::get('/struktur', [StructureController::class, 'index'])->name('pages.structures');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service:slug}/unduh', [ServiceController::class, 'download'])->name('services.download');
Route::get('/potensi', [PotentialController::class, 'index'])->name('potentials.index');
Route::get('/apbdes', [TransparencyController::class, 'apbdes'])->name('transparency.apbdes');
Route::get('/statistik', [TransparencyController::class, 'stats'])->name('transparency.stats');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/pengaduan', [ComplaintController::class, 'index'])->name('complaints.index');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->name('complaints.store');
Route::get('/pengaduan/lacak', [ComplaintController::class, 'track'])->name('complaints.track');

// Auth Routes
Route::get('/admin', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Protected Admin Dashboard Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::middleware('permission:pages')->group(function (): void {
        Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
        Route::post('/pages', [AdminPageController::class, 'store'])->name('pages.store');
        Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
        Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('pages.destroy');
    });

    Route::middleware('permission:finances')->group(function (): void {
        Route::get('/finances', [AdminFinanceController::class, 'index'])->name('finances.index');
        Route::post('/finances', [AdminFinanceController::class, 'store'])->name('finances.store');
        Route::put('/finances/{finance}', [AdminFinanceController::class, 'update'])->name('finances.update');
        Route::delete('/finances/{finance}', [AdminFinanceController::class, 'destroy'])->name('finances.destroy');
        Route::post('/finances/{finance}/justifications', [AdminFinanceController::class, 'storeJustification'])->name('finances.justifications.store');
        Route::delete('/justifications/{justification}', [AdminFinanceController::class, 'destroyJustification'])->name('justifications.destroy');
    });

    Route::middleware('permission:stats')->group(function (): void {
        Route::get('/stats', [AdminStatController::class, 'index'])->name('stats.index');
        Route::post('/stats', [AdminStatController::class, 'store'])->name('stats.store');
        Route::put('/stats/{stat}', [AdminStatController::class, 'update'])->name('stats.update');
        Route::delete('/stats/{stat}', [AdminStatController::class, 'destroy'])->name('stats.destroy');
    });

    Route::middleware('permission:services')->group(function (): void {
        Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
    });

    Route::middleware('permission:potentials')->group(function (): void {
        Route::get('/potentials', [AdminPotentialController::class, 'index'])->name('potentials.index');
        Route::post('/potentials', [AdminPotentialController::class, 'store'])->name('potentials.store');
        Route::put('/potentials/{potential}', [AdminPotentialController::class, 'update'])->name('potentials.update');
        Route::delete('/potentials/{potential}', [AdminPotentialController::class, 'destroy'])->name('potentials.destroy');
    });

    Route::middleware('permission:galleries')->group(function (): void {
        Route::get('/galleries', [AdminGalleryController::class, 'index'])->name('galleries.index');
        Route::post('/galleries', [AdminGalleryController::class, 'store'])->name('galleries.store');
        Route::delete('/galleries/{gallery}', [AdminGalleryController::class, 'destroy'])->name('galleries.destroy');
    });

    Route::middleware('permission:complaints')->group(function (): void {
        Route::get('/complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::put('/complaints/{complaint}', [AdminComplaintController::class, 'update'])->name('complaints.update');
    });

    // Superadmin-Only Routes
    Route::middleware('superadmin')->group(function (): void {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::put('/users/{user}/permissions', [UserManagementController::class, 'updatePermissions'])->name('users.permissions.update');
        Route::put('/users/{user}/password', [UserManagementController::class, 'resetPassword'])->name('users.password.reset');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

        Route::get('/infos', [AdminInfoController::class, 'index'])->name('infos.index');
        Route::put('/infos', [AdminInfoController::class, 'update'])->name('infos.update');

        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/structures', [AdminStructureController::class, 'index'])->name('structures.index');
        Route::post('/structures', [AdminStructureController::class, 'storeStructure'])->name('structures.store');
        Route::delete('/structures/{structure}', [AdminStructureController::class, 'destroyStructure'])->name('structures.destroy');
        Route::post('/institutions/{institution}/members', [AdminStructureController::class, 'storeMember'])->name('institutions.members.store');
        Route::delete('/institution-members/{member}', [AdminStructureController::class, 'destroyMember'])->name('institutions.members.destroy');
    });
});

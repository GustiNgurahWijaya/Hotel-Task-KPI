<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\HkInventoryController;
use App\Http\Controllers\HkRoomWorksheetController;
use App\Http\Controllers\HkRosterController;
use App\Http\Controllers\HkSpecialProjectController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController; // Import Controller Dashboard
use App\Http\Controllers\IT\NetworkController;
use App\Http\Controllers\IT\AssetController;
use App\Http\Controllers\IT\LogController;
use App\Http\Controllers\IT\ITTaskController; // Import controller tugas baru

Route::get('/', function () {
    return redirect()->route('login');
});

// Rute Dashboard yang sudah diarahkan ke Controller
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // === PROFILE MANAGEMENT ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === OPERATIONAL TASKS (Bisa diakses semua level) ===
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');

    // === HOUSEKEEPING (General) ===
    Route::get('/hk/inventory', [HkInventoryController::class, 'index'])->name('hk.inventory.index');
    Route::post('/hk/inventory', [HkInventoryController::class, 'store'])->name('hk.inventory.store');
    Route::patch('/hk/inventory/{inventory}/stock', [HkInventoryController::class, 'updateStock'])->name('hk.inventory.updateStock');

    Route::get('/hk/room-worksheet', [HkRoomWorksheetController::class, 'index'])->name('hk.room_worksheet.index');
    Route::post('/hk/room-worksheet', [HkRoomWorksheetController::class, 'store'])->name('hk.room_worksheet.store');
    Route::patch('/hk/room-worksheet/{id}/status', [HkRoomWorksheetController::class, 'updateStatus'])->name('hk.room_worksheet.updateStatus');
    Route::put('/hk/room-worksheet/{id}', [HkRoomWorksheetController::class, 'update'])->name('hk.room_worksheet.update');

    Route::get('/hk/public-area', ['\App\Http\Controllers\HkPublicAreaController', 'index'])->name('hk.public_area.index');
    Route::post('/hk/public-area', ['\App\Http\Controllers\HkPublicAreaController', 'store'])->name('hk.public_area.store');

    Route::get('/hk/roster', [HkRosterController::class, 'index'])->name('hk.roster.index');

    // === HK SPECIAL PROJECTS (Staff bisa lihat, ambil, dan selesaikan) ===
    Route::get('/hk/special-projects', [HkSpecialProjectController::class, 'index'])->name('hk.special_projects.index');
    Route::patch('/hk/special-projects/{id}/start', [HkSpecialProjectController::class, 'startProject'])->name('hk.special_projects.start');
    Route::patch('/hk/special-projects/{id}/complete', [HkSpecialProjectController::class, 'completeProject'])->name('hk.special_projects.complete');

    // === PROTECTED ROUTES: HANYA MANAGER & SUPERADMIN ===
    Route::middleware('manager_admin')->group(function () {
        // User/Employee Management
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.user.index');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.user.store');

        // Manager rilis tugas
        Route::post('/hk/special-projects', [HkSpecialProjectController::class, 'store'])->name('hk.special_projects.store');

        // Roster Control
        Route::post('/hk/roster/store', [HkRosterController::class, 'store'])->name('hk.roster.store');
        Route::delete('/hk/roster/{id}', [HkRosterController::class, 'destroy'])->name('hk.roster.destroy');
    });

    // === INFORMATION TECHNOLOGY (IT) MODULES ===
    Route::prefix('it')->name('it.')->group(function () {
        // Network Overview
        Route::get('/network', [NetworkController::class, 'index'])->name('network.index');

        // TAMBAHKAN BARIS INI:
        Route::post('/network/import', [NetworkController::class, 'import'])->name('network.import');

        // Tambahkan baris ini:
        Route::post('/network/manual', [NetworkController::class, 'storeManual'])->name('network.storeManual');

        // Asset Inventory
        Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');

        // System Logs
        // === System Logs ===
        Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
        Route::post('/logs/store', [LogController::class, 'store'])->name('logs.store');

        Route::get('/tasks/export', [ITTaskController::class, 'export'])->name('tasks.export');

        // Daily Tasks Module (Checklist, Activity, Action Plan)
        Route::get('/tasks', [ITTaskController::class, 'index'])->name('tasks.index');
        // Tambahkan baris ini di dalam group IT:
        Route::put('/tasks/{task}', [App\Http\Controllers\IT\ITTaskController::class, 'update'])->name('tasks.update');
        Route::post('/tasks/store', [ITTaskController::class, 'store'])->name('tasks.store');
    });
});

require __DIR__ . '/auth.php';

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HotspotController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [HotspotController::class, 'index'])->name('admin.dashboard');
    Route::get('/live-data', [HotspotController::class, 'liveData'])->name('admin.live');

    Route::post('/users', [HotspotController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/users/{id}', [HotspotController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [HotspotController::class, 'destroyUser'])->name('admin.users.destroy');

    Route::delete('/active/{id}', [HotspotController::class, 'kickUser'])->name('admin.active.kick');
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\RadarController;
use Illuminate\Support\Facades\Route;

// Tampilkan halaman login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Dashboard Route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/site-list', [DashboardController::class, 'getSiteList'])->name('dashboard.site-list');
Route::get('/dashboard/site-detail', [DashboardController::class, 'getSiteDetail'])->name('dashboard.site-detail');
Route::get('/dashboard/export-site-detail', [DashboardController::class, 'exportSiteDetail'])->name('dashboard.exportSiteDetail');
Route::get('/dashboard/print-site-detail', [DashboardController::class, 'printSiteDetail'])->name('dashboard.printSiteDetail');

// User Route
Route::get('/user', [UserController::class, 'index'])->name('users.index');
Route::get('/user/create', [UserController::class, 'create'])->name('users.create');
Route::post('/user', [UserController::class, 'store'])->name('users.store');
Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/user/{user}', [UserController::class, 'update'])->name('users.update');
Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('users.destroy');

// Data Route
Route::get('/data', [DataController::class, 'index'])->name('data.index');
Route::get('/data/sites', [DataController::class, 'obtainSites'])->name('data.obtainSites');
Route::get('/data-attendance', [DataController::class, 'attendance'])->name('data.attendance');
Route::get('/data-activity', [DataController::class, 'activity'])->name('data.activity');
Route::get('/data-patrol', [DataController::class, 'patrol'])->name('data.patrol');
Route::post('/data/search', [DataController::class, 'searchAttendance'])->name('data.searchAttendance');
Route::post('/data/search/activity', [DataController::class, 'searchActivity'])->name('data.searchActivity');
Route::post('/data/search/patrol', [DataController::class, 'searchPatrol'])->name('data.searchPatrol');
Route::post('/data/export-attendance', [DataController::class, 'exportAttendance'])->name('data.exportAttendance');
Route::post('/data/export-activity', [DataController::class, 'exportActivity'])->name('data.exportActivity');
Route::post('/data/export-patrol', [DataController::class, 'exportPatrol'])->name('data.exportPatrol');

// Radar Route
Route::get('/radar', [RadarController::class, 'index'])->name('radar');
Route::get('/radar/data', [RadarController::class, 'getCustomerLocations'])->name('radar.data');

Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh.token');
Route::middleware('auth:api')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
});
// Rute lainnya

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;

Route::get('/', [PageController::class, 'home']);

Route::get('/login', [PageController::class, 'login']);

Route::get('/signin', [PageController::class, 'signin']);

Route::get('/signinnext', [PageController::class, 'signinnext']);

Route::get('/forgotpass', [PageController::class, 'forgotpass']);

Route::get('/otpsent', [PageController::class, 'otpsent']);

Route::get('/dashboard', [PageController::class, 'dashboard']);

Route::get('/announcements', [PageController::class, 'announcements']);

Route::get('/announcepost', [PageController::class, 'announcepost']);

Route::get('/reportsadmin', [PageController::class, 'reportsadmin']);

Route::get('/reportsadmin1', [PageController::class, 'reportsadmin1']);

Route::get('/reportsadmin2', [PageController::class, 'reportsadmin2']);

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/signup-step1', [AuthController::class, 'registerStep1'])->name('register.step1');

Route::post('/signup-step2', [AuthController::class, 'registerStep2'])->name('register.step2');

Route::get('/reportsadmin3', [PageController::class, 'reportsadmin3']);

Route::get('/reportsadmin5', [PageController::class, 'reportsadmin5']);

Route::get('/reportsadmin6', [PageController::class, 'reportsadmin6']);

Route::get('/reportsadmin7', [PageController::class, 'reportsadmin7']);

Route::get('/reportsadmin8', [PageController::class, 'reportsadmin8']);

Route::get('/settingsadmin', [PageController::class, 'settingsadminmain']);

Route::get('/settingsadmin1', [PageController::class, 'settingsadmin1']);
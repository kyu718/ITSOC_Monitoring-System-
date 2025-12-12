<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;

// Home & Pages
Route::get('/', [PageController::class, 'home']);
Route::get('/login', [PageController::class, 'login']);
Route::get('/forgotpass', [PageController::class, 'forgotpass']);
Route::get('/otpsent', [PageController::class, 'otpsent']);
Route::get('/dashboard', [PageController::class, 'dashboard']);
Route::get('/dashstudent', [PageController::class, 'dashstudent']);
Route::get('/announcements', [PageController::class, 'announcements']);
Route::get('/announcements_studs', [PageController::class, 'announcements_studs']);
Route::get('/announcepost_students', [PageController::class, 'announcepost_students']);
Route::get('/announcepost', [PageController::class, 'announcepost']);

// Reports
Route::get('/reportsadmin', [PageController::class, 'reportsadmin']);
Route::get('/reportstudents', [PageController::class, 'reportstudents']);
Route::get('/reportstudents', [PageController::class, 'reportstudents']);
Route::get('/reportsadmin1', [PageController::class, 'reportsadmin1']);
Route::get('/reportsadmin2', [PageController::class, 'reportsadmin2']);
Route::get('/reportsadmin3', [PageController::class, 'reportsadmin3']);
Route::get('/reportsadmin5', [PageController::class, 'reportsadmin5']);
Route::get('/reportsadmin6', [PageController::class, 'reportsadmin6']);
Route::get('/reportsadmin7', [PageController::class, 'reportsadmin7']);
Route::get('/reportsadmin8', [PageController::class, 'reportsadmin8']);
Route::get('/reportsstudents8', [PageController::class, 'reportsstudents8']);

//Submissions
Route::get('/submissionadmin1', [PageController::class, 'submissionadmin1']);

// Settings
Route::get('/settingsadminmain', [PageController::class, 'settingsadminmain']);
Route::get('/settingstudentsmain', [PageController::class, 'settingstudentsmain']);
Route::get('/settingsadmin1', [PageController::class, 'settingsadmin1']);
Route::get('/settingstudent1', [PageController::class, 'settingstudent1']);

// Login & Logout
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Step 1: show form and handle submission
Route::get('/signin', [RegisterController::class, 'showStep1']);
Route::post('/signup-step1', [RegisterController::class, 'registerStep1'])->name('register.step1');

// Step 2: show password form and handle submission
Route::get('/signinnext', [RegisterController::class, 'showStep2']);
Route::post('/signup-step2', [RegisterController::class, 'registerStep2'])->name('register.step2');

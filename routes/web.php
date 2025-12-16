<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InteractionLogController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SystemRoleController;

Route::get('/', function () {
    return view('welcome');
});

// Customer Routes
Route::resource('customers', CustomerController::class);

// Lead Routes
Route::resource('leads', LeadController::class);

// Category Routes
Route::resource('categories', CategoryController::class);

// Interaction Log Routes
Route::resource('interaction-logs', InteractionLogController::class);

// Staff Routes
Route::resource('staff', StaffController::class);

// Account Routes
Route::resource('accounts', AccountController::class);

// System Role Routes
Route::resource('system-roles', SystemRoleController::class);

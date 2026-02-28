<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\InwardOutwardController;
use App\Http\Controllers\HomeController;

// Home route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Category CRUD routes
Route::resource('categories', CategoryController::class);

// Material routes
Route::resource('materials', MaterialController::class);

// Inward-Outward routes
Route::get('/inward-outward', [InwardOutwardController::class, 'create'])->name('inward-outward.create');
Route::post('/inward-outward', [InwardOutwardController::class, 'store'])->name('inward-outward.store');

// API route for dynamic material dropdown
Route::get('/api/materials-by-category/{categoryId}', [InwardOutwardController::class, 'getMaterialsByCategory']);
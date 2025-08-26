<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SubcategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Category Routes
Route::resource('categories', CategoryController::class);

// Subcategory Routes
Route::resource('subcategories', SubcategoryController::class);

// Product Routes
Route::resource('products', ProductController::class);

// Get subcategories by category (AJAX)
Route::get('/categories/{category}/subcategories', function ($category) {
    $subcategories = \App\Models\Subcategory::where('category_id', $category->id)
        ->active()
        ->ordered()
        ->get(['id', 'name']);
    return response()->json($subcategories);
})->name('categories.subcategories');

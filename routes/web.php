<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Routes pour les produits - CORRIGER les noms des paramètres
Route::prefix('produits')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/nouveau', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product:slug}', [ProductController::class, 'show'])->name('show');
    Route::get('/{product:slug}/modifier', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product:slug}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{product:slug}', [ProductController::class, 'destroy'])->name('destroy');
});

// Routes pour les catégories
Route::prefix('categories')->name('categories.')->group(function () {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::post('/', [CategoryController::class, 'store'])->name('store');
    Route::get('/{category:slug}', [CategoryController::class, 'show'])->name('show');
    Route::put('/{category:slug}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/{category:slug}', [CategoryController::class, 'destroy'])->name('destroy');
});

// Pages statiques
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

Route::get('/a-propos', function () {
    return view('pages.about');
})->name('about');

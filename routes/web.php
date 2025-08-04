<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;
use App\Models\Category;

Route::get('/', function () {
    return view('dashboard', [
        'products' => Product::with('category')->get(),
        'categories' => Category::with('products')->get(),
    ]);
})->middleware(['auth', 'verified']); // protect it like /dashboard

// Optional: remove if you want only root dashboard
Route::get('/dashboard', function () {
    return view('dashboard', [
        'products' => Product::with('category')->get(),
        'categories' => Category::with('products')->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

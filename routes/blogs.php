<?php

use App\Http\Controllers\Blogs\CategoryController;
use App\Http\Controllers\Blogs\NewsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::redirect('blogs', '/blogs/category');

    Route::get('blogs/category', [CategoryController::class, 'index'])->name('blogs.category.index');

    Route::get('blogs/category/create', [CategoryController::class, 'create'])->name('blogs.category.create');
    Route::post('blogs/category', [CategoryController::class, 'store'])->name('blogs.category.store');
    Route::get('blogs/category/{id}/edit', [CategoryController::class, 'edit'])->name('blogs.category.edit');
    Route::put('blogs/category/{id}', [CategoryController::class, 'update'])->name('blogs.category.update');
    Route::delete('blogs/category/{id}', [CategoryController::class, 'destroy'])->name('blogs.category.destroy');

    Route::get('blogs/news', [NewsController::class, 'index'])->name('blogs.news.index');
});

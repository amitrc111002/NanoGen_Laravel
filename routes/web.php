<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\PDFController;

Route::post('/generate', [ContentController::class, 'generate'])->middleware(['auth'])->name('generate');
Route::post('/chat', [ChatController::class, 'chat'])->middleware(['auth'])->name('chat');
Route::post('/download-pdf', [PDFController::class, 'download'])->middleware(['auth'])->name('download.pdf');

Route::get('/history/{post}', [PostController::class, 'show'])->middleware(['auth'])->name('posts.show');
Route::post('/posts/{post}/download', [PostController::class, 'download'])->middleware(['auth'])->name('posts.download');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->middleware(['auth'])->name('posts.destroy');

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/dashboard', [HomeController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

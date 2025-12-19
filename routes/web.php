<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMemberController;
use App\Http\Controllers\Admin\AdminProgramController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminMessageController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil-desa', [ProfileController::class, 'index'])->name('profile');
Route::get('/program-kerja', [ProgramController::class, 'index'])->name('program');
Route::get('/galeri-kegiatan', [GalleryController::class, 'index'])->name('gallery');
Route::get('/tim-kkn', [TeamController::class, 'index'])->name('team');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->group(function () {
    // Login Routes
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Protected Admin Routes
    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        // Member Management
        Route::resource('members', AdminMemberController::class, ['as' => 'admin']);
        
        // Program Management
        Route::resource('programs', AdminProgramController::class, ['as' => 'admin']);
        
        // Gallery Management
        Route::resource('galleries', AdminGalleryController::class, ['as' => 'admin']);
        
        // Message Management
        Route::resource('messages', AdminMessageController::class, ['as' => 'admin', 'only' => ['index', 'show', 'destroy']]);
    });
});

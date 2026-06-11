<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;

use App\Http\Controllers\Admin\CustomerExperienceController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Language Switcher
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Frontend
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

// Dashboard redirect (for Breeze compatibility)
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gallery CRUD
    Route::resource('galleries', GalleryController::class);

    // Services CRUD
    Route::resource('services', ServiceController::class)->except(['show']);

    // Customer Experiences CRUD
    Route::resource('customer-experiences', CustomerExperienceController::class)->except(['show']);
    Route::post('customer-experiences/update-section', [CustomerExperienceController::class, 'updateSection'])->name('customer-experiences.update-section');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/upload-image', [SettingController::class, 'uploadImage'])->name('settings.upload-image');
    Route::delete('/settings/delete-image', [SettingController::class, 'deleteImage'])->name('settings.delete-image');

    // Contact Messages
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages.index');
    Route::delete('/messages/{contactMessage}', [AdminController::class, 'destroyMessage'])->name('messages.destroy');

    // Vision Mission
    Route::get('/vision-mission', [AdminController::class, 'visionMission'])->name('vision-mission.index');
    Route::post('/vision-mission', [AdminController::class, 'updateVisionMission'])->name('vision-mission.update');
});

require __DIR__.'/auth.php';

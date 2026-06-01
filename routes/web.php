<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeSettingController;
use App\Http\Controllers\WebsiteCmsController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::view('/login', 'auth.login')->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/home', [HomeSettingController::class, 'edit'])->name('admin.home.edit');
    Route::post('/home', [HomeSettingController::class, 'update'])->name('admin.home.update');

    // Website CMS sections
    Route::prefix('cms')->group(function () {
        Route::get('/navbar', [WebsiteCmsController::class, 'navbar'])->name('admin.cms.navbar');
        Route::get('/hero', [WebsiteCmsController::class, 'hero'])->name('admin.cms.hero');
        Route::get('/features', [WebsiteCmsController::class, 'features'])->name('admin.cms.features');
        Route::get('/services', [WebsiteCmsController::class, 'services'])->name('admin.cms.services');
        Route::get('/projects', [WebsiteCmsController::class, 'portfolio'])->name('admin.cms.projects');
        Route::get('/testimonials', [WebsiteCmsController::class, 'testimonials'])->name('admin.cms.testimonials');
        Route::get('/footer', [WebsiteCmsController::class, 'footer'])->name('admin.cms.footer');
        Route::get('/contact', [WebsiteCmsController::class, 'contact'])->name('admin.cms.contact');
        Route::get('/whatsapp', [WebsiteCmsController::class, 'whatsapp'])->name('admin.cms.whatsapp');
    });
});

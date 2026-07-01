<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageContentController;

/*
|--------------------------------------------------------------------------
| Public Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/learning-approach', [PageController::class, 'learningApproach'])->name('learning-approach');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/admission', [PageController::class, 'admission'])->name('admission');
Route::post('/admission/inquiry', [PageController::class, 'submitInquiry'])->name('admission.submit');
Route::get('/notices', [PageController::class, 'notices'])->name('notices');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [PageController::class, 'submitContact'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Admin Dashboard & CMS Routes (Secured)
|--------------------------------------------------------------------------
*/
Route::middleware(AdminMiddleware::class)->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Home
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Page Content Editor
    Route::get('/pages/{pageKey}/edit', [PageContentController::class, 'edit'])->name('pages.edit');
    Route::post('/pages/{pageKey}/update', [PageContentController::class, 'update'])->name('pages.update');
    Route::post('/pages/{pageKey}/inline-update', [PageContentController::class, 'inlineUpdate'])->name('pages.inline-update');

    // Admission Inquiries
    Route::get('/inquiries', [DashboardController::class, 'inquiries'])->name('inquiries.index');
    Route::get('/inquiries/download-pdf', [DashboardController::class, 'downloadPDF'])->name('inquiries.download-pdf');
    Route::post('/inquiries/{inquiry}/status', [DashboardController::class, 'updateInquiryStatus'])->name('inquiries.status');
    Route::post('/inquiries/{inquiry}/toggle-select', [DashboardController::class, 'toggleInquirySelection'])->name('inquiries.toggle-select');
    Route::post('/inquiries/{inquiry}/toggle-reject', [DashboardController::class, 'toggleInquiryRejection'])->name('inquiries.toggle-reject');
    Route::delete('/inquiries/{inquiry}', [DashboardController::class, 'deleteInquiry'])->name('inquiries.delete');

    // Contact Messages
    Route::get('/messages', [DashboardController::class, 'messages'])->name('messages.index');
    Route::post('/messages/{message}/status', [DashboardController::class, 'updateMessageStatus'])->name('messages.status');
    Route::delete('/messages/{message}', [DashboardController::class, 'deleteMessage'])->name('messages.delete');

    // Site Settings
    Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');
    Route::post('/settings/update', [DashboardController::class, 'updateSettings'])->name('settings.update');
});

<?php

use App\Http\Controllers\AuthJobController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\ContactController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Pages
Route::get('/', [PageController::class , 'home'])->name('home');
Route::get('/about', [PageController::class , 'about'])->name('about');
Route::get('/faq', [FaqController::class , 'publicIndex'])->name('faq');
Route::get('/contact', [ContactController::class , 'create'])->name('contact');
Route::post('/contact', [ContactController::class , 'store'])->name('contact.store');

// Jobs Public
Route::get('/jobs', [JobController::class , 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class , 'show'])->name('jobs.show');
// Authenticated User Routes (Seekers and Employers)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PageController::class , 'dashboard'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class , 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class , 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class , 'destroy'])->name('profile.destroy');

    // Applications for Seeker
    Route::post('/jobs/{job}/apply', [ApplicationController::class , 'store'])->name('applications.store');
    Route::get('/my-applications', [ApplicationController::class , 'seekerIndex'])->name('applications.seeker');
    Route::get('/my-applications/{application}', [ApplicationController::class , 'seekerShow'])->name('applications.show');
    Route::get('/my-applications/{application}/edit', [ApplicationController::class , 'seekerEdit'])->name('applications.edit');
    Route::patch('/my-applications/{application}', [ApplicationController::class , 'seekerUpdate'])->name('applications.update');

    // Reviews
    Route::post('/reviews', [ReviewController::class , 'store'])->name('reviews.store');

    // Employer Routes
    Route::prefix('employer')->name('employer.')->middleware(\App\Http\Middleware\ApprovedEmployer::class)->group(function () {
            Route::resource('jobs', AuthJobController::class);
            Route::post('jobs/{job}/duplicate', [AuthJobController::class , 'duplicate'])->name('jobs.duplicate');
            Route::get('jobs/{job}/applications', [ApplicationController::class , 'employerIndex'])->name('applications.index');
            Route::get('applications/{application}', [ApplicationController::class , 'employerShow'])->name('applications.show');
            Route::patch('applications/{application}/status', [ApplicationController::class , 'updateStatus'])->name('applications.updateStatus');
        }
        );

        // Admin Routes
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AdminController::class , 'dashboard'])->name('dashboard');
            Route::get('/users', [AdminController::class , 'users'])->name('users.index');
            Route::patch('/users/{user}', [AdminController::class , 'updateUserRole'])->name('users.update');
            Route::patch('/users/{user}/toggle-approval', [AdminController::class , 'toggleApproval'])->name('users.toggle-approval');
            Route::get('/jobs', [AdminController::class , 'jobs'])->name('jobs.index');
            Route::patch('/jobs/{job}/toggle-status', [AdminController::class , 'toggleJobStatus'])->name('jobs.toggle-status');
            Route::get('/applications', [AdminController::class , 'applicationsIndex'])->name('applications.index');
            Route::get('/applications/{application}', [AdminController::class , 'applicationsShow'])->name('applications.show');
            Route::patch('/applications/{application}/status', [AdminController::class , 'updateApplicationStatus'])->name('applications.updateStatus');
            Route::resource('faqs', FaqController::class);
            Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['create', 'show', 'edit']);
            Route::get('/reviews', [AdminController::class , 'reviews'])->name('reviews.index');
            Route::patch('/reviews/{review}/approve', [ReviewController::class , 'approve'])->name('reviews.approve');
            Route::get('/contacts', [AdminController::class , 'contacts'])->name('contacts.index');
        }
        );
    });

require __DIR__ . '/auth.php';

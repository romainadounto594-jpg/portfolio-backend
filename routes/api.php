<?php

use App\Http\Controllers\Api\AdminCategoryController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AdminMessageController;
use App\Http\Controllers\Api\AdminProfileController;
use App\Http\Controllers\Api\AdminProjectController;
use App\Http\Controllers\Api\AdminSiteSettingController;
use App\Http\Controllers\Api\AdminSkillController;
use App\Http\Controllers\Api\AdminTestimonialController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PublicPortfolioController;
use Illuminate\Support\Facades\Route;

// Public Portfolio API
Route::prefix('public')->group(function () {
    Route::get('/portfolio', [PublicPortfolioController::class, 'index']);
    Route::get('/projects', [PublicPortfolioController::class, 'projects']);
    Route::post('/contact', [PublicPortfolioController::class, 'contact'])->middleware('throttle:10,1');
    Route::get('/sitemap.xml', [PublicPortfolioController::class, 'sitemap']);
});

// Admin Authentication
Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/dashboard', [AdminDashboardController::class, 'stats']);

        // Projects CRUD
        Route::get('/projects', [AdminProjectController::class, 'index']);
        Route::post('/projects', [AdminProjectController::class, 'store']);
        Route::get('/projects/{project}', [AdminProjectController::class, 'show']);
        Route::match(['put', 'patch', 'post'], '/projects/{project}', [AdminProjectController::class, 'update']);
        Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy']);
        Route::patch('/projects/{project}/toggle-publish', [AdminProjectController::class, 'togglePublish']);
        Route::patch('/projects/{project}/toggle-featured', [AdminProjectController::class, 'toggleFeatured']);

        // Categories CRUD
        Route::get('/categories', [AdminCategoryController::class, 'index']);
        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update']);
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy']);

        // Testimonials CRUD
        Route::get('/testimonials', [AdminTestimonialController::class, 'index']);
        Route::post('/testimonials', [AdminTestimonialController::class, 'store']);
        Route::match(['put', 'patch', 'post'], '/testimonials/{testimonial}', [AdminTestimonialController::class, 'update']);
        Route::delete('/testimonials/{testimonial}', [AdminTestimonialController::class, 'destroy']);
        Route::patch('/testimonials/{testimonial}/toggle-publish', [AdminTestimonialController::class, 'togglePublish']);

        // Contact Messages
        Route::get('/messages', [AdminMessageController::class, 'index']);
        Route::get('/messages/{message}', [AdminMessageController::class, 'show']);
        Route::patch('/messages/{message}/read', [AdminMessageController::class, 'markAsRead']);
        Route::patch('/messages/{message}/unread', [AdminMessageController::class, 'markAsUnread']);
        Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy']);

        // Profile & Showreel
        Route::get('/profile', [AdminProfileController::class, 'show']);
        Route::match(['put', 'patch', 'post'], '/profile', [AdminProfileController::class, 'update']);

        // Site Settings
        Route::get('/site-settings', [AdminSiteSettingController::class, 'show']);
        Route::match(['put', 'patch', 'post'], '/site-settings', [AdminSiteSettingController::class, 'update']);

        // Skills & Software
        Route::get('/skills', [AdminSkillController::class, 'index']);
        Route::post('/skills', [AdminSkillController::class, 'store']);
        Route::put('/skills/{skill}', [AdminSkillController::class, 'update']);
        Route::delete('/skills/{skill}', [AdminSkillController::class, 'destroy']);
    });
});

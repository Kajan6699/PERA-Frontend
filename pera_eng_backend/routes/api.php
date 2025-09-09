<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --------------------------- Projects ---------------------------

// Extra project endpoints (put specific/static first)
Route::prefix('projects')->name('projects.')->group(function () {
    Route::get('stats',  [ProjectController::class, 'stats'])->name('stats');
    Route::get('counts', [ProjectController::class, 'counts'])->name('counts'); // alias for stats if you need
    Route::get('count',  [ProjectController::class, 'count'])->name('count');   // ?status=finished|completed

    // Support both POST and PATCH from frontend for status updates/toggles
    Route::match(['post', 'patch'], '{project}/status', [ProjectController::class, 'updateStatus'])
        ->whereNumber('project')
        ->name('status');
});

// RESTful projects resource
Route::apiResource('projects', ProjectController::class);

// ---------------------- Contact Messages ------------------------

// Admin/listing endpoints used by your React admin (ContactManagement)
Route::get('contact-messages', [ContactController::class, 'index']);
Route::get('contact-messages/export', [ContactController::class, 'export']); // CSV
Route::get('contact-messages/{contactMessage}', [ContactController::class, 'show'])
    ->whereNumber('contactMessage');
Route::patch('contact-messages/{contactMessage}', [ContactController::class, 'update'])
    ->whereNumber('contactMessage');
Route::delete('contact-messages/{contactMessage}', [ContactController::class, 'destroy'])
    ->whereNumber('contactMessage');

// Public contact form (used by website "Contact Us" page)
Route::post('contact', [ContactController::class, 'store'])->name('contact.store');

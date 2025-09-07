<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Main Portfolio Routes
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/contact', 'contact')->name('contact');
});

// Contact Form Submission with rate limiting
Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit')
    ->middleware('throttle:3,10');

// Maintenance route (commented out until needed)
// Route::get('/maintenance', function() {
//     return view('maintenance');
// })->name('maintenance');

// Testing route (can be removed in production)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// Fallback route for 404 pages
Route::fallback(function() {
    return redirect()->route('home');
});

Route::middleware(['auth', 'verified'])->group(function() {
    // Protected routes would go here
});
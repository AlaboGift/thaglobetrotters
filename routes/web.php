<?php
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CustomRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PastTripController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/home', function () {
    return redirect('/');
});

Route::post('package/{slug}/book', [BookingController::class, 'store'])->middleware('throttle:10,1');
Route::get('booking/callback', [BookingController::class, 'callback'])->middleware('throttle:30,1');
Route::post('paystack/webhook', [BookingController::class, 'webhook']);
Route::post('package/{slug}/review', [ReviewController::class, 'store'])->middleware('throttle:5,10');
Route::post('contact', [ContactMessageController::class, 'store'])->middleware('throttle:5,1');
Route::post('package/custom', [CustomRequestController::class, 'store'])->middleware('throttle:5,1');

Route::get('gallery', [PastTripController::class, 'gallery']);
Route::get('gallery/{slug}', [PastTripController::class, 'album']);

Route::controller(HomeController::class)->group(function(){
    Route::get('/', 'index');
    Route::get('packages', 'packages');
    Route::get('package/{slug}', 'package');
    Route::get('/about', 'about');
    Route::get('/contact', 'contact');
    Route::get('/faqs', 'faqs');
    Route::get('/terms', 'terms');
    Route::get('/privacy', 'privacy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/dev_routes.php';

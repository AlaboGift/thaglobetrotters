<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CustomRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PastTripController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:web']], function () {

    Route::get('/logout', [AuthController::class, 'logout']);

    Route::group(['middleware' => ['check-admin']], function () {

        Route::redirect('/admin', '/dashboard');

        Route::controller(DashboardController::class)->group(function () {
            Route::get('/dashboard', 'index');
            Route::get('/admin/customers', 'customers');
            Route::get('/admin/account', 'account');
            Route::post('/admin/account', 'updateAccount');
        });

        Route::controller(CustomRequestController::class)->prefix('admin/custom-requests')->group(function () {
            Route::get('/', 'index');
            Route::get('/{id}', 'show')->whereNumber('id');
            Route::post('/{id}', 'update')->whereNumber('id');
            Route::post('/delete/{id}', 'delete');
        });

        Route::controller(BookingController::class)->prefix('admin/bookings')->group(function () {
            Route::get('/', 'index');
            Route::get('/{id}', 'show')->whereNumber('id');
            Route::post('/{id}', 'update')->whereNumber('id');
            Route::post('/{id}/check', 'check')->whereNumber('id');
        });

        Route::controller(ContactMessageController::class)->prefix('admin/messages')->group(function () {
            Route::get('/', 'index');
            Route::get('/{id}', 'show')->whereNumber('id');
            Route::post('/delete/{id}', 'delete');
        });

        Route::controller(CategoryController::class)->prefix('admin/categories')->group(function () {
            Route::post('/quick', 'quick');
            Route::get('/', 'index');
            Route::get('/create', 'create');
            Route::post('/store', 'store');
            Route::get('/edit/{id}', 'edit');
            Route::post('/edit/{id}', 'update');
            Route::post('/delete/{id}', 'delete');
        });

        Route::redirect('/admin/sub-categories', '/admin/categories');

        Route::controller(PastTripController::class)->prefix('admin/gallery')->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create');
            Route::post('/store', 'store');
            Route::get('/edit/{id}', 'edit');
            Route::post('/edit/{id}', 'update');
            Route::post('/delete/{id}', 'delete');
            Route::post('/photos/{id}/cover', 'cover');
            Route::post('/photos/{id}/delete', 'deletePhoto');
        });

        Route::controller(ReviewController::class)->prefix('admin/reviews')->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create');
            Route::post('/store', 'save');
            Route::get('/edit/{id}', 'edit')->whereNumber('id');
            Route::post('/edit/{id}', 'update')->whereNumber('id');
            Route::post('/status/{id}', 'status')->whereNumber('id');
            Route::post('/delete/{id}', 'delete')->whereNumber('id');
        });

        Route::controller(PackageController::class)->prefix('admin/packages')->group(function () {
            Route::get('/', 'index');
            Route::get('/create', 'create');
            Route::post('/store', 'store');
            Route::get('/edit/{id}', 'edit');
            Route::post('/edit/{id}', 'update');
            Route::post('/delete/{id}', 'delete');
            Route::post('/publish/{id}', 'publish');
            Route::get('set-layout/{type}', 'setLayout')->whereIn('type', ['grid', 'list']);

            Route::prefix('images')->group(function () {
                Route::get('/{id}', 'images');
                Route::post('/{id}', 'updateImages');
                Route::post('/{id}/delete', 'deleteImage');
                Route::post('/{id}/default', 'defaultImage');
            });
        });
    });
});

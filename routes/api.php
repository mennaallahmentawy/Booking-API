<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\OTPController;
use App\Http\Controllers\Booking\BookingController;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Event\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Auth
Route::post('register',[AuthController::class, 'register'])->middleware('guest');
Route::post('login',[AuthController::class, 'login'])->middleware('guest');
Route::post('logout',[AuthController::class, 'logout'])->middleware('auth:sanctum');
//OTP
Route::post('verify-otp', [OTPController::class, 'verify']);


//category
Route::middleware(['auth:sanctum' , 'role:admin'])->group(function(){
    Route::post('category.store',action: [CategoryController::class, 'store']);
    Route::post('category.update/{id}',[CategoryController::class, 'update']);
    Route::delete('category.delete/{id}',[CategoryController::class, 'destroy'] );
});
Route::get('category.index',[CategoryController::class, 'index']);
Route::get('category.show/{id}',[CategoryController::class, 'show']);


//Events
Route::middleware(['auth:sanctum' , 'role:admin'])->group(function(){
    Route::post('event.store',action: [EventController::class, 'store']);
    Route::post('event.update/{id}',[EventController::class, 'update']);
    Route::delete('event.delete/{id}',[EventController::class, 'destroy'] );
});
Route::get('event.index',[EventController::class, 'index']);
Route::get('event.show/{id}',[EventController::class, 'show']);

//booking
Route::middleware(['auth:sanctum'])->group(function(){
    Route::post('event/booking/{eventId}', [BookingController::class, 'book']);
    Route::get('mybooking', [BookingController::class, 'myBooking']);
    Route::post('cancel/{id}', [BookingController::class, 'cancel']);
});
Route::get('book.index',[BookingController::class, 'index']);
Route::get('book.show/{id}',[BookingController::class, 'show']);




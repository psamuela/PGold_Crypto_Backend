<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OTPController;
use App\Http\Controllers\RateController;
use App\Http\Controllers\GiftcardController;

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/otp/send', [OTPController::class, 'send']);
Route::post('auth/otp/verify', [OTPController::class, 'verify']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('user', function(Request $req){ return $req->user(); });
    Route::get('rates/crypto', [RateController::class, 'cryptoRate']);
    Route::get('rates/giftcards', [RateController::class, 'giftcards']);
    Route::post('giftcards/pay', [GiftcardController::class, 'pay']);
});

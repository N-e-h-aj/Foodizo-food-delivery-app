<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\OTPVerificationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);



    // Step 1: Show the form to enter email
    Route::get('/forgot-password', [OTPVerificationController::class, 'showForgotForm'])
        ->name('password.request');

    // Step 2: Submit email to receive OTP
    Route::post('/forgot-password', [OTPVerificationController::class, 'sendForgotOtp'])
        ->name('password.email');

    // Step 3: Show OTP verification form
    Route::get('/verify-forgot-otp', [OTPVerificationController::class, 'showOtpForm'])
        ->name('password.verifyforgot.otp');

    // Step 4: Submit OTP to verify
    Route::post('verify-forgot-otp', [OTPVerificationController::class, 'verifyForgetOtp'])
        ->name('password.verify.otp.submit');

    // Step 5: Show password reset form (after OTP is verified)
    Route::get('/reset-password', [OTPVerificationController::class, 'showResetForm'])
        ->name('password.reset');

    // Step 6: Submit new password
    Route::post('/reset-password', [OTPVerificationController::class, 'resetPassword'])
        ->name('password.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/verify-email', [OTPVerificationController::class, 'showForm'])->name('verify.otp.form');
    Route::post('/verify-email', [OTPVerificationController::class, 'verify'])->name('verify.otp');
    Route::get('/resend-email', [OTPVerificationController::class, 'sendOTP'])->name('resend.otp');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

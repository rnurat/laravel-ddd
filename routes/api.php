<?php

use App\Auth\Presentation\Http\SignIn\SignInController;
use App\Auth\Presentation\Http\SignUp\SignUpController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('sign-up', SignUpController::class);
    Route::post('sign-in', SignInController::class);
});

<?php

use App\Http\Controllers\EmailVerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ForgetPasswordController;
use App\Http\Controllers\GoogleDriveController;
use App\Http\Controllers\UserAuthenticatorController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::post('/make-hash-password', function (Request $request) {
    $passwordText = $request->password;
    return Hash::make($passwordText);
});


Route::post('user-authenticator',UserAuthenticatorController::class);

Route::post('forget-password',ForgetPasswordController::class);

Route::post('/gdrive-backup', [GoogleDriveController::class, 'Gdrive']);

Route::get('/verify-email', [EmailVerificationController::class, 'verifyEmail']);

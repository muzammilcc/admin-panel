<?php

use App\Http\Controllers\Api\LogoutLoginAlertUser;
use Illuminate\Support\Facades\Route;
use App\Livewire\ActivateTallyLicense;
use App\Http\Controllers\SugamLoginController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\Filament\LogoutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/admin');
});

Route::post('admin-login', SugamLoginController::class)->name('admin-login');

Route::get('admin-login', function () {
    // return Hash::make('admin@123');
    return view('login');
});

// Route::get('make-password',function() {
//     return Hash::make('admin@123');
// });

Route::post('admin/logout', LogoutController::class)->name('filament.admin.auth.logout');

Route::get('/activate-tally-license', ActivateTallyLicense::class)->name('activate-tally-license');

Route::get('/reset-password', function () {
    return view('reset-password');
});

Route::post('/reset-password', ResetPasswordController::class)->name('reset-password');

Route::get('/logout-login-alert-user', [LogoutLoginAlertUser::class, 'handleRequest']);

Route::get('/redirectURL', function () {
    $url = session('redirectURL');
    return view('redirecturl', ['url' => $url]);
})->name('redirectURL');

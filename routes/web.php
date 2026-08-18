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

Route::get('/login', function () {
    return redirect('/admin');
})->name('login');


Route::get('/integrated-preview', function () {
    return view('integrated-preview');
});

Route::post('admin-login', SugamLoginController::class)->name('admin-login');

Route::get('admin-login', function () {
    // return Hash::make('admin@123');
    return view('login');
});

Route::get('/seed-local-user', function () {
    $user = \App\Models\User::updateOrCreate(
        ['user_name' => 'admin'],
        [
            'name' => 'Local Admin',
            'sugam_user_id' => 'local-admin-001',
            'user_name' => 'admin',
            'password' => 'admin@123',
            'sugam_url' => 'http://localhost',
            'token' => 'local-test-token-12345',
            'user_data' => [
                'id' => 'local-admin-001',
                'name' => 'Local Admin',
                'user_name' => 'admin',
                'account_id' => 'local-account-001',
                'account_name' => 'Local Test Account',
                'sugam_url' => 'http://localhost',
                'toc_server_ip_c' => '127.0.0.1',
                'toc_gateway_server_ip_c' => '127.0.0.1',
                'start_date' => '2024-01-01',
                'end_date' => '2030-12-31',
                'active_users' => '5',
                'tally_version' => 'TallyPrime 4.0',
                'member_of_name' => 'Enjay IT Solutions',
                'tally_version_dom' => json_encode([
                    'TallyPrime 4.0' => 'TallyPrime 4.0',
                    'TallyPrime 3.0.1' => 'TallyPrime 3.0.1',
                    'TallyPrime 3.0' => 'TallyPrime 3.0',
                    'TallyPrime 2.1' => 'TallyPrime 2.1',
                ]),
            ],
        ]
    );

    return response()->json([
        'status' => 'success',
        'message' => 'Local admin user created/updated successfully!',
        'user_name' => 'admin',
        'password' => 'admin@123',
        'sugam_url' => 'http://localhost'
    ]);
});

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

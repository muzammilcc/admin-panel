<?php

namespace App\Services;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Http;
use Filament\Notifications\Notification;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Validation\ValidationException;

class AdminLogin
{

    public static function login($data)
    {
        $loginResponse = self::authenticateAdmin($data);
        $userData = $loginResponse['user'] ?? null;

        if (is_null($userData)) {
            self::throwInvalidMessage();
            return false;
        }

        $userData['email_forgot_pass'] = $data['email_forgot_pass'] ?? null;

        $token = $loginResponse['token'];
        $user = AdminLogin::sugamAdminUser($userData, $token);

        if (! Filament::auth()->attempt(self::getLoginCredentials($data), $data['remember'] ?? false)) {
            self::throwInvalidMessage();
            return false;
        }

        $user = Filament::auth()->user();
        if (($user instanceof FilamentUser) && (! $user->canAccessPanel(Filament::getCurrentPanel()))) {
            Filament::auth()->logout();

            self::throwInvalidMessage();
        }
        session()->regenerate();

        session(['userDetail' => $user['sugam_url']]);
        return true;
    }

    public static function getLoginCredentials($data)
    {
        return [
            'user_name' => $data['user_name'],
            'password'  => $data['password'],
            'sugam_url' => $data['sugam_url'],
        ];
    }

    public static function authenticateAdmin($data)
    {
        $url = env('ADMIN_URL') . 'sugam/api/login';
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post($url, $data);

        $body = json_decode($response->body(), true);

        $status  = $body['status'] ?? '401';

        if ($status  == 401) {
            self::throwInvalidMessage();
            return false;
        }

        return $body;
    }


    public static function sugamAdminUser($userData, $token)
    {
        $sugamUserId = $userData['id'] ?? null;
        $userName = $userData['name'] ?? null;
        $sugamUrl = $userData['sugam_url'] ?? null;

        // Try to find by sugam_user_id first (preferred), otherwise by user_name + sugam_url
        $user = null;
        if (! empty($sugamUserId)) {
            $user = User::where('sugam_user_id', $sugamUserId)->first();
        }

        if (! $user && ! empty($userName) && ! empty($sugamUrl)) {
            $user = User::where('user_name', $userName)
                        ->where('sugam_url', $sugamUrl)
                        ->first();
        }

        if (! $user instanceof User) {
            $input = [
                'name' => $userName,
                'user_name' => $userName,
                'password' => $userData['password'] ?? null,
                'sugam_url' =>  $sugamUrl,
                'sugam_user_id' => $sugamUserId,
                'token' => $token
            ];

            $input['user_data'] = $userData;
            $input['email_forgot_pass'] = $userData['email_forgot_pass'] ?? null;

            $user = User::create($input);
        } else {
            // Update existing record instead of creating duplicates
            $user->user_data = $userData;
            $user->password = $userData['password'] ?? $user->password;
            $user->sugam_url = $sugamUrl ?? $user->sugam_url;
            $user->sugam_user_id = $sugamUserId ?? $user->sugam_user_id;
            $user->token = $token;
            $user->email_forgot_pass = $userData['email_forgot_pass'] ?? $user->email_forgot_pass;
            $user->save();
        }

        return $user;
    }


    public static  function throwFailureValidationException(): never
    {
        throw ValidationException::withMessages([
            'data.login' => __('filament-panels::pages/auth/login.messages.failed'),
        ]);
    }


    public static function throwInvalidMessage()
    {
        Notification::make()
            ->title(__('Invalid Credentials'))
            ->body('Please check your credentials')
            ->danger()
            ->send();
    }
}


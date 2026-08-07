<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class AdminForgetPasswordService
{
    public static function resetAdminPassword($request)
    {

        if (self::isInValidInput($request)) {
            return false;
        }

        $userName = $request->get('user_name');
        $email = $request->get('email');
        $sugamUrl = $request->get('sugam_url');

        return self::isSugamUserValid($userName, $email, $sugamUrl);
    }

    public static function isSugamUserValid($userName, $email, $sugamUrl)
    {
        $userDB = DB::table('users')
            ->where('name', $userName)
            ->where('sugam_url', $sugamUrl)
            ->first(['email_forgot_pass']);

        if (!$userDB || empty($userDB->email_forgot_pass) || $userDB->email_forgot_pass != $email) {
            return response()->json(['error' => 'Email not found'], 404);
        }

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post(env("ADMIN_URL") . 'sugam/api/user-password-reset', [
            'username' => $userName,
            'email' => $email,
            'url' => $sugamUrl
        ]);

        return json_decode($response->body(), true);
    }

    public static function isInValidInput($request)
    {

        $rules = [
            'username' => 'required',
            'email' => 'required|email',
            'sugam_url' => 'required|url',
        ];

        $data = [
            'username' => $request->get('user_name'),
            'email' => $request->get('email'),
            'sugam_url' => $request->get('sugam_url'),
        ];
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return true;
        }
        return false;
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class UserAuthService
{
    public static function setUserPassword($request)
    {
        
        if (self::isInValidInput($request)) 
        {
            return false;
        }

        $userName = $request->get('username');
        $password = $request->get('password');
        $url = $request->get('url');
        $password = Hash::make($password);

        return self::updateSugamUser($userName,$password,$url);
    }

    public static function updateSugamUser($userName,$password,$url)
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->post(env("ADMIN_URL").'sugam/api/user-update', [
            'username' => $userName,
            'password' => $password,
            'url' => $url
        ]);
        return $response->body();
    }

    public static function isInValidInput($request)
    {
       
        $rules = [
            'username' => 'required',
            'password' => 'required|min:3',
            'url' => 'required|url',
        ];

        $data = [
            'username' => $request->get('username'),
            'password' => $request->get('password'),
            'url' => $request->get('url'),
        ];

        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return true; 
        }

        return false;
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SugamTallyAPI;
use Illuminate\Http\Request;

class LogoutLoginAlertUser extends Controller
{
    public function handleRequest(Request $request)
    {
        $user_logout = $request->query('user_logout');
        $toc_url = $request->query('toc_url');
        $expiry = $request->query('exp');
        
        if (!isset($user_logout) || !isset($toc_url) || empty($user_logout) || empty($toc_url)) {
            return redirect()->to('/');
        }

        if ($expiry < time()) {
            return redirect()->away('https://' . $toc_url . '?link_expiry');
        }

        try {
            $response = SugamTallyAPI::allUserLogout($user_logout, false, [$toc_url, $user_logout]);
            if ($response) {
                return redirect()->away('https://' . $toc_url . '?user_logout');
            } else {
                return redirect()->away('https://' . $toc_url . '?user_logout_failed');
            }
        } catch (\Exception $e) {
            return redirect()->away('https://' . $toc_url . '?user_logout_failed');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\AdminLogin;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\URL;

class SugamLoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $data = $request->all();
        /**
         *  Condition handle for the implementation status to save data.
        */
        if (isset($data['email_forgot_pass'])) {
            $authenticated = AdminLogin::login($data);
            if ($authenticated) {
                return response()->json([
                    'message' => 'email_forgot_pass exists — do not redirect to admin panel',
                    'redirect' => true,
                    'response' => $authenticated
                ]);
            } else {
                $previousUrl = URL::previous();
                return redirect($previousUrl . '?invalid_admin');
            }
        } else {
            $authenticated = AdminLogin::login($data);
            if ($authenticated) {
                return redirect('/admin');
            }
            $previousUrl = URL::previous();
            return redirect($previousUrl . '?invalid_admin');
        }
    }
}


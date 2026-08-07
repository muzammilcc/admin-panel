<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function verifyEmail(Request $request)
    {
        // Validate the incoming request
        $validatedData = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'email'    => 'required|email|max:255',
            'toc_url'  => 'required|url',
            'expiry'   => 'required|integer|gt:' . time(),
        ]);

        // Extract validated data
        $user_id = $validatedData['user_id'];
        $email = $validatedData['email'];
        $toc_url = $validatedData['toc_url'];
        $expiry = $validatedData['expiry'];

        if ($expiry < time()) {
            return redirect()->away($toc_url . '?ln_expr');
        }

        // Proceed with saving the email if the link is not expired
        $save_email = User::where('id', $user_id)->update(['email_forgot_pass' => $email]);

        // Send notifications based on the result
        if ($save_email) {
            return redirect()->away('/admin/configuration?AddEmailShowMsg=true');
        } else {
            return redirect()->away($toc_url . '?ln_expr');
        }
    }
}

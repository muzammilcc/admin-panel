<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AdminForgetPasswordService;

class ForgetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return AdminForgetPasswordService::resetAdminPassword($request);

    }
}

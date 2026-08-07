<?php

namespace App\Http\Responses;

use App\Services\AdminLogin;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as Responsable;

class LogoutResponse implements Responsable
{
    public function toResponse($request): RedirectResponse
    {
        $userUrlDetail = '/admin';
        if ($request->session()->exists('userDetail')) {
            $userUrlDetail = $request->session()->only(['userDetail']);
            $userUrlDetail = $userUrlDetail['userDetail'];
        }

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->away($userUrlDetail);
    }
}

<?php

namespace App\Http\Controllers\Filament;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse;

class LogoutController
{
    public function __invoke()
    {
        Filament::auth()->logout();
       return app(LogoutResponse::class);
    }
}

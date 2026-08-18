<?php

namespace App\Filament\Resources\WidgetsResource\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SubscriptionWidgets extends Widget
{
    // protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = -1;

    protected static string $view = 'filament.resources.widgets-resource.widgets.subscription-widgets';

    public function getData(): array
    {
        $userData = Auth::user()->user_data ?? [];
        return [
            'activeUsers' => $userData['active_users'] ?? 'N/A',
            'startDate' => $userData['start_date'] ?? null,
            'endDate' => $userData['end_date'] ?? null,

        ];
    }

}

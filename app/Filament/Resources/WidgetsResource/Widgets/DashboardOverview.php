<?php

namespace App\Filament\Resources\WidgetsResource\Widgets;

use App\Models\Contract;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class DashboardOverview extends BaseWidget
{
    protected static ?string $pollingInterval = null;
    protected static ?int $sort = -2;
    protected int | string | array $columnSpan = '2';


    protected function getStats(): array
    {
        $user = Auth::user();
        $userData =  $user->user_data;

        return [
            Stat::make('Total User', $userData['active_users'] ?? 0),
            Stat::make('Tally Version',$userData['tally_version'] ?? '' ),
            Stat::make('Partner ', $userData['member_of_name'] ?? ''),
        ];
    }
}

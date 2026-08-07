<?php

namespace App\Filament\Resources\TicketResource\Widgets;

use App\Filament\Resources\TicketResource\Pages\ListTickets;
use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;


class TicketStats extends BaseWidget
{
    use InteractsWithPageTable;
    protected function getStats(): array
    {
        return [
            Stat::make('All',   $this->getPageTableQuery()->count()),
            Stat::make('Assigned',   $this->getPageTableQuery()->whereIn('status', Ticket::assignedStatus())->count()),
            Stat::make('In Process',  $this->getPageTableQuery()->whereIn('status',Ticket::inProcessStatus())->count()),
            Stat::make('Resolved',  $this->getPageTableQuery()->whereIn('status', Ticket::closedStatus())->count()),
        ];
    }

    protected function getTablePage(): string
    {
        return ListTickets::class;
    }
}

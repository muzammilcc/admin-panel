<?php

namespace App\Filament\Resources\TicketResource\Pages;

use Filament\Actions;
use App\Models\Ticket;
use Filament\Actions\CreateAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Resources\Components\Tab;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\TicketResource;
use Illuminate\Database\Eloquent\Model;
use Filament\Pages\Concerns\ExposesTableToWidgets;

class ListTickets extends ListRecords
{
    use ExposesTableToWidgets;
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->successRedirectUrl(route('filament.admin.resources.tickets.index'))
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return Ticket::getWidgets();
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'Assigned' => Tab::make()->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', Ticket::assignedStatus())),
            'In Process' => Tab::make()->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status',Ticket::inProcessStatus())),
            'Resolved' => Tab::make()->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', Ticket::closedStatus())),
        ];
    }
}

<?php

namespace App\Filament\Resources\TicketResource\Pages;

use Filament\Actions;
use App\Models\Ticket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\TicketResource;

class EditTicket extends EditRecord
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public static function getWidgets(): array
    {
        return [
            Ticket::class,
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record = TicketResource::editActionAPI($record,$data);
        return $record;
    }
}

<?php

namespace App\Filament\Resources\TicketResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use App\Filament\Resources\TicketResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function handleRecordCreation(array $data): Model
    {
            $inputData = $data;
            unset($data['id']);
            unset($data['attachments']);
            $user = Auth::user();
            $accountId = $user->user_data['account_id'] ?? '';
            $data['status'] = 'Assigned';
            $data['account_id'] = $accountId;
            $data['ticket_source'] = 'Toc_Admin_Panel';
            $data['products_c'] = 'tallycloud';
            $data['assigned_user_id'] = 'c50c29ea-43bc-5318-2317-5ff2a1c4623f';

          $data = TicketResource::createActionAPI($data,$inputData);


        return static::getModel()::create($data);
    }
}

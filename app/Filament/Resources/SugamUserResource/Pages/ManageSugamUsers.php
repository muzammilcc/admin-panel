<?php

namespace App\Filament\Resources\SugamUserResource\Pages;

use App\Filament\Resources\SugamUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSugamUsers extends ManageRecords
{
    protected static string $resource = SugamUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}

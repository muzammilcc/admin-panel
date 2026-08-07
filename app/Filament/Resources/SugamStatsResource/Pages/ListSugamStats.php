<?php

namespace App\Filament\Resources\SugamStatsResource\Pages;

use App\Filament\Resources\SugamStatsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSugamStats extends ListRecords
{
    protected static string $resource = SugamStatsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

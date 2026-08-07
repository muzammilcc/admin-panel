<?php

namespace App\Filament\Resources\BackupResource\Pages;

use App\Filament\Resources\BackupResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class Restore extends ViewRecord
{
    protected static string $resource = BackupResource::class;
    protected static string $view = 'filament.pages.restore';
}

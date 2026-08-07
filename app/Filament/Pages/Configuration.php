<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Configuration extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.configuration';

    protected static ?int $navigationSort = 5;
}

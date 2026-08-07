<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class TallyManagement extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    // protected static ?string $navigationIcon = '/path/to/your/image.png';

    protected static string $view = 'filament.pages.tally-management';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Tally Managements';

}

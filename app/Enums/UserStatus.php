<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserStatus: string implements HasColor, HasIcon, HasLabel
{
    case Blank = '';
    case Active = 'Active';
    case Inactive = 'Inactive';



    public function getLabel(): string
    {
        return match ($this) {
            self::Blank => '',
            self::Active => 'Online',
            self::Inactive => 'Offline',

        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Blank => 'grey',
            self::Active => 'success',
            self::Inactive => 'warning',

        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Blank => '',
            self::Active => 'heroicon-m-sparkles',
            self::Inactive => 'heroicon-m-arrow-path',
        };
    }
}

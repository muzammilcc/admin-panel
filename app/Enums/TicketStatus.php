<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum TicketStatus: string implements HasColor, HasIcon, HasLabel
{
    case New = 'New';
    case Assigned = 'Assigned';
    case In_Process = 'In Process';
    case Customer_Side_Pending = 'Customer Side Pending';
    case Pending = 'Pending';
    case Under_Observation = 'Under Observation';
    case Close_Request = 'Close Request';
    case Reopen = 'Reopen';
    case OEM_Escalated = 'OEM Escalated';
    case Rejected = 'Rejected';
    case Resolved = 'Resolved';
    case Dupe_Closed = 'Dupe Closed';
    case Closed = 'Closed';



    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Assigned',
            self::Assigned => 'Assigned',
            self::Reopen => 'Assigned',
            self::In_Process => 'In Process',
            self::Customer_Side_Pending => 'In Process',
            self::Pending => 'In Process',
            self::OEM_Escalated => 'In Process',
            self::Under_Observation => 'In Process',
            self::Close_Request => 'Resolved',
            self::Rejected => 'Resolved',
            self::Resolved => 'Resolved',
            self::Dupe_Closed => 'Resolved',
            self::Closed => 'Closed',

        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::New,self::Assigned,self::Reopen => 'gray',
            self::In_Process, self::Customer_Side_Pending,self::Pending,self::OEM_Escalated,self::Under_Observation  => 'info',
            self::Rejected ,self::Close_Request,self::Dupe_Closed,self::Resolved,self::Closed  => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::New,self::Assigned,self::Reopen => 'heroicon-m-pencil-square',
            self::In_Process, self::Customer_Side_Pending,self::Pending,self::OEM_Escalated,self::Under_Observation  => 'heroicon-m-wrench',
            self::Rejected ,self::Close_Request,self::Dupe_Closed,self::Resolved,self::Closed  => 'heroicon-m-check-badge',
        };
    }
}

<?php

namespace App\Filament\Resources\WidgetsResource\Widgets;

use Filament\Tables;
use App\Models\Ticket;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\TicketResource;
use Illuminate\Database\Eloquent\Model;
use Filament\Widgets\TableWidget as BaseWidget;

class TicketList extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?string $heading = 'Open Tickets';


    public function table(Table $table): Table
    {
        return $table
            ->query(
                TicketResource::getEloquentQuery()->whereNotIn('status',Ticket::closedStatus())

            )
            ->columns([
                TextColumn::make('ticket_number')
                    ->searchable()
                    ->sortable()
                    ->alignLeft(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('medium')
                    ->alignLeft(),

                TextColumn::make('status')
                    ->badge()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('assigned_user_id_name')
                    ->label('Assigned To')
                    ->sortable()
                    ->searchable()
                    ->limit(30),

                TextColumn::make('due_date')->date()
                    ->label('Resolution Date')
                    ->sortable()
                    ->searchable(),

                    TextColumn::make('created_at')->date()
                    ->sortable()
                    ->searchable()
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                ->form(Ticket::getForm())
                ->icon('heroicon-m-pencil-square')
                ->using(function (Model $record, array $data): Model {
                  return  TicketResource::editActionAPI($record,$data);
                }),
            ])
            ->defaultSort('ticket_number');
    }
}

<?php

namespace App\Filament\Resources;

use App\Models\Backup;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\BackupResource\Pages;

class BackupResource extends Resource
{
    protected static ?string $model = Backup::class;
    protected static ?string $label = 'Backup/Restore';

    protected static ?string $navigationIcon = 'heroicon-o-cloud-arrow-down';
    protected static ?int $navigationSort = 4;
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('snapshot_datetime_c', 'desc')
            ->columns([
                TextColumn::make('snapshot_datetime_c')->label('Date Time')->sortable()->searchable(),

                TextColumn::make('backup_status_c')->label('Backup Status')->badge()->sortable()->searchable()
                    ->color(static function ($state): string {
                        if ($state === 'success') {
                            return 'success';
                        } else if ($state === 'failed') {
                            return 'warning';
                        } else if ($state === 'error') {
                            return "danger";
                        }
                        return 'secondary';
                    }),

            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make()->label('List Data')->button(),
            ])
            ->bulkActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBackups::route('/'),
            'view' => Pages\Restore::route('/{record}'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SugamStatsResource\Pages;
use App\Filament\Resources\SugamStatsResource\RelationManagers;
use App\Models\SugamStats;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SugamStatsResource extends Resource
{
    protected static ?string $model = SugamStats::class;

    protected static bool $isDiscovered = false;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static bool $isDiscovered = true;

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
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSugamStats::route('/'),
            // 'create' => Pages\CreateSugamStats::route('/create'),
            // 'edit' => Pages\EditSugamStats::route('/{record}/edit'),
        ];
    }
}

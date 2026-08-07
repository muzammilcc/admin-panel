<?php

namespace App\Filament\Resources\SugamStatsResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class StatsRelationManager extends RelationManager
{
    protected static string $relationship = 'stats';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('user')
            ->emptyStateHeading('No user stats')
            ->emptyStateIcon('heroicon-s-exclamation-triangle')
            ->emptyStateDescription('')
            ->columns([
                Tables\Columns\TextColumn::make("name")
                ->searchable(),
                Tables\Columns\TextColumn::make("ip_address")
                ->searchable(),
                Tables\Columns\TextColumn::make("device_os")
                ->searchable(),
                Tables\Columns\TextColumn::make("browser_version")
                ->searchable(),
                Tables\Columns\TextColumn::make("browser_name")
                ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                ->label('Login Date')
                ->dateTime()
                ,
                Tables\Columns\TextColumn::make("login_status")
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Success' => 'success',
                        'Failed' => 'danger',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make("location")
                    ->icon('heroicon-m-map-pin')
                    ->formatStateUsing(fn ($state) => "<a href='{$state}' target='_blank'>Login Location</a>")
                    ->html(),

            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ])->deferLoading();
    }

    protected function getTableQuery(): Builder
{
    return $this->getOwnerRecord()
        ->stats()
        ->getQuery()
        ->orderBy('sugam_stats.created_at', 'desc'); // Disambiguate the column
}

}


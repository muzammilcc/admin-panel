<?php

namespace App\Filament\Resources;

use Filament\Tables;
use Filament\Forms\Form;
use App\Models\SugamUser;
use Filament\Tables\Table;
use App\Enums\TicketStatus;
use App\Services\SugamTallyAPI;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\SugamUserResource\Pages;
use App\Filament\Resources\SugamStatsResource\RelationManagers\StatsRelationManager;
use Filament\Forms\Components\TagsInput;
use Filament\Notifications\Notification;

class SugamUserResource extends Resource
{
    protected static ?string $label = 'User Management';

    protected static ?string $model = SugamUser::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 2;

    protected $casts = [
        'status' => TicketStatus::class,
    ];


    public static function form(Form $form): Form
    {
        return $form
            ->schema([]);
    }

    public static function table(Table $table): Table
    {
        $ip_restriction = auth()->user()->ip_restriction;
        // $ip_restriction = 0;
        $login_alert = auth()->user()->login_alert;
        // $login_alert = 0;
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('status')->searchable()->badge(),
                TextColumn::make('last_login_date')->dateTime()->searchable()->sortable(),
                TextColumn::make('ip_allowed_1')->label('Ip Allowed')->searchable()->sortable()->badge()->color('success')->limit(25)->tooltip(function (TextColumn $column): ?string {
                    $state = $column->getState();
                    return $state;
                })->visible(function () use ($ip_restriction) {
                    return $ip_restriction === 'enable';
                }),
                TextColumn::make('login_alert_c')
                    ->label('Login Alerts')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color(function ($state) {
                        return $state == '1' ? 'success' : 'danger';
                    })
                    ->limit(25)
                    ->formatStateUsing(function ($state) {
                        return $state == '1' ? 'On' : 'Off';
                    })
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        return $state == '1' ? 'This user receives login alerts.' : 'This user does not receive login alerts.';
                    })
                    ->visible(function () use ($login_alert) {
                        return $login_alert === '1';
                    }),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Action::make('Forget Password')->label('Reset Password')->modalWidth(MaxWidth::Medium)
                    ->form([
                        TextInput::make('new_password')->password()->revealable()->required()->regex('/^(?=.*[A-Z])(?=.*[^\w\s]).*$/')->minLength(8),

                        TextInput::make('confirm_password')->password()->required()->revealable()->same('new_password'),
                    ])
                    ->modalWidth(MaxWidth::Medium)
                    ->action(function (array $data, SugamUser $record) {
                        $userData[] = [
                            'userName' => $record['name'] ?? '',
                            'Password' => $data['new_password'] ?? ''
                        ];
                        SugamTallyAPI::forgetPassword($userData, 'user', false);
                        return true;
                    })
                    ->disabled(function (SugamUser $record) {
                        return $record['user_type'] == 'Admin User';
                    })
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                BulkAction::make('Logout')->icon('heroicon-s-arrow-left-start-on-rectangle')->requiresConfirmation()->tooltip('Force logout users from the Cloud')
                    ->action(fn(Collection $records) =>  SugamTallyAPI::allUserLogout($records->pluck('name')->toArray(), true)),

                BulkAction::make('Add IP')->icon('heroicon-s-signal')->label("Add")
                    ->tooltip('Add IP address to selected users')
                    ->visible(function () use ($ip_restriction) {
                        return $ip_restriction === 'enable';
                    })
                    ->form([
                        TagsInput::make('ip_allowed_1')->label('New IP Address')->placeholder('192.168.0.1')->color('success')->helperText('Press Enter Key to add IP addresses. You can add up to 12 IP address.')->required()->nestedRecursiveRules(['ip'])->rule('max:12'),
                    ])
                    ->action(function (Collection $records, array $data) {
                        $ipAllowed = $data['ip_allowed_1'] ?? [];
                        $usersID = $records->pluck('id')->toArray();
                        $sanitize_ip_address = implode(', ', array_filter($ipAllowed, function ($ip) {
                            return filter_var($ip, FILTER_VALIDATE_IP);
                        }));
                        return SugamTallyAPI::saveUserIPtoRemote($sanitize_ip_address, $usersID, 'applied');
                    }),
                BulkAction::make('Remove Ip')->label('Remove')->icon('heroicon-s-signal-slash')->tooltip('Remove the IP address from selected users')
                    ->requiresConfirmation()
                    ->visible(function () use ($ip_restriction) {
                        return $ip_restriction === 'enable';
                    })
                    ->action(function (Collection $records) {
                        return SugamTallyAPI::saveUserIPtoRemote("", $records->pluck('id')->toArray(), 'disable');
                    }),
                BulkAction::make('add_login_alert')->label('Add Alert')
                    ->icon('heroicon-s-bell-alert')
                    ->requiresConfirmation()
                    ->visible(function () use ($login_alert) {
                        return $login_alert == '1';
                    })
                    ->tooltip('Add the login alerts on selected users')
                    ->action(function (Collection $records) {
                        $response = SugamTallyAPI::loginAlert(1, $records->pluck('id')->toArray(), true);
                        if ($response) {
                            Notification::make()->title('Success')->body('Login alerts have been successfully added.')->success()->send();
                        } else {
                            Notification::make()->title('Error')->body('Failed to remove login alerts. Please try again.')->danger()->send();
                        }
                    }),
                BulkAction::make('remove_login_alert')->label('Remove Alert')
                    ->icon('heroicon-s-bell-slash')
                    ->requiresConfirmation()
                    ->visible(function () use ($login_alert) {
                        return $login_alert == '1';
                    })
                    ->tooltip('Remove the login alerts from selected users')
                    ->action(function (Collection $records) {
                        $response = SugamTallyAPI::loginAlert(0, $records->pluck('id')->toArray(), true);

                        if ($response) {
                            Notification::make()->title('Success')->body('Login alerts have been successfully removed.')->success()->send();
                        } else {
                            Notification::make()->title('Error')->body('Failed to remove login alerts. Please try again.')->danger()->send();
                        }
                    }),
                // ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSugamUsers::route('/'),
            'view' => Pages\SugamUser::route('/{record}'),
        ];
    }


    public static function getRelations(): array
    {
        return [
            StatsRelationManager::class,
        ];
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema(SugamUser::getInfoList());
    }
}

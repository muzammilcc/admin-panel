<?php

namespace App\Models;

use App\Enums\UserStatus;
use App\Services\SugamTallyAPI;
use Sushi\Sushi;
use Carbon\Carbon;
use App\Models\SugamStats;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Model;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Fieldset;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Actions\Action;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SugamUser extends Model
{
    // use HasFactory;
    use HasFactory, Sushi;
    protected $casts = [
        'id' => 'string',
        'status' => UserStatus::class
    ];
    protected $keyType = 'string';
    public function getRows()
    {
        try {
            $sugamUserData = [];
            $user = Auth::user();
            $accountId = $user->user_data['account_id'] ?? '';
            $userQuery = "(account_id = '" . $accountId . "')" ?? "";
            $sugamRequestData = [
                "rest_data" => [
                    "module_name" => "SugamUser",
                    "max_result" => 25,
                    "sort" => "updated_at",
                    "order_by" => "DESC",
                    "query" => $userQuery,
                    "favorite" => false,
                    "save_search" => false,
                    "save_search_id" => null,
                    "assigned_user_id" => null,
                    "advance_search" => false,
                    "advance_search_json" => null,
                    "multi_initial_filter" => null,
                    "name_value_list" => [
                        "select_fields" => [
                            "id",
                            "name",
                            "user_type",
                            "sugam_url",
                            "account_id",
                            'status',
                            'last_login_date',
                            'ip_allowed_1',
                            'ip_allowed_2',
                            'login_alert_c'
                        ]
                    ]
                ],
            ];
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL') . 'api/v1/getentry-list-new', $sugamRequestData);
            if ($response->successful()) {
                $response = $response->json();

                if (isset($response['error_message'])) {
                    return [];
                }

                $sugamUserData = $response['data'] ?? [];

                $listOfPagination = $response['meta']['last_page'] ?? 1;
                $startOfPagination = ($response['meta']['from'] ?? 0) + 1;
                $paginationPath = $response['meta']['path'] ?? '';
                $mergedData = [];
                for ($currentPage = $startOfPagination; $currentPage <= $listOfPagination; $currentPage++) {
                    if (empty($paginationPath)) break;
                    $paginationResponse = Http::withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $user->token,
                        'Content-Type' => 'application/json',
                    ])->post($paginationPath . "?page=" . $currentPage, $sugamRequestData);
                    if ($paginationResponse->successful()) {
                        $responseData = $paginationResponse->json()['data'] ?? [];
                        $mergedData[] = $responseData;
                    }
                }

                $allMerged = count($mergedData) > 0 ? array_merge(...$mergedData) : [];
                $finalResponseData = array_merge($allMerged, $sugamUserData);
                $get_status = SugamTallyAPI::getLiveStatusUsr($finalResponseData);
                return is_array($get_status) ? $get_status : [];
            }

            return [];
        } catch (\Throwable $th) {
            return [];
        }
    }
    public function stats()
    {
        return $this->belongsToMany(SugamStats::class, 'sugamuser_sugam_stat', 'sugamuser_id', 'sugam_stat_id');
    }

    public static function getInfoList()
    {
        $ip_restriction = auth()->user()->ip_restriction;
        return [
            Split::make([

                Section::make('Basic Details')
                    ->icon('heroicon-o-user-group')
                    ->headerActions([
                        Action::make('Logout User')
                            ->icon('heroicon-s-arrow-left-start-on-rectangle')
                            ->action(function (SugamUser $record) {
                                return SugamTallyAPI::allUserLogout($record->pluck('name')->toArray(), false);
                            }),
                    ])
                    ->schema([
                        TextEntry::make('name')->icon('heroicon-m-user-circle'),

                        TextEntry::make('status')->badge(),

                        Fieldset::make('Label')->schema([
                            TextEntry::make('ip_allowed_1')->label('Network IP')->icon('heroicon-m-globe-alt'),
                        ])->label("Allowed Ip's")->visible(function () use ($ip_restriction) {
                            return $ip_restriction === 'enable';
                        })

                    ])->columns(2),

                Section::make('Timeline ')
                    ->icon('heroicon-o-calendar-days')
                    ->schema([

                        TextEntry::make('last_login_date')
                            ->weight(FontWeight::Bold)
                            ->tooltip(function (TextEntry $component): ?string {
                                $state = $component->getState();
                                return Carbon::parse(strtotime($state))
                                    ->setTimezone("Asia/Kolkata")
                                    ->format('Y-m-d h:i:s A') ?? '';
                            })
                            ->date(),

                    ])->grow(false),

            ])->from('sm')->columnSpanFull(),
        ];
    }
}

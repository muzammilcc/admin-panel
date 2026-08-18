<?php

namespace App\Models;

use Sushi\Sushi;
use Carbon\Carbon;

use App\Enums\TicketStatus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\Textarea;
use Illuminate\Database\Eloquent\Model;
use Filament\Infolists\Components\Split;
use Filament\Forms\Components\FileUpload;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Forms\Components\{Hidden, TextInput};
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Filament\Resources\TicketResource\Widgets\TicketStats;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;


class Ticket extends Model
{
    use HasFactory, Sushi;
    protected $casts = [
        'id' => 'string',
        'ticket_number' => 'string',
        'status' => TicketStatus::class,
        'attachments' => 'array',
    ];

    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'problem_observed'
    ];


    public function getRows()
    {
        try {
            $user = Auth::user();
            $accountId = $user->user_data['account_id'] ?? '';
            $userQuery = "(account_id = '" . $accountId . "')" ?? "";
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL') . 'api/v1/getentry-list-new', [
                "rest_data" => [
                    "module_name" => "Ticket",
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
                            'id',
                            'ticket_number',
                            'name',
                            'status',
                            'contact_id',
                            'account_id',
                            'phone_primary',
                            'email_primary',
                            // 'sup_desgn_c',
                            // 'customer_type',
                            'ticket_source',
                            'due_date',
                            'products_c',
                            'support_mode',
                            // 'ticket_raised_by_c',
                            // 'tally_verson_c',
                            // 'help_taken_from_c',
                            'tocproblemreported_c',
                            // 'server_os_c',
                            'problem_observed',
                            'resolution',
                            'root_cause',
                            'created_at',
                            'updated_at',
                            // 'attachement_c',
                            'assigned_user_id',
                        ]
                    ]
                ],
                "page" => "0"
            ]);

            if ($response->successful()) {
                $response = $response->json();

                if (isset($response['error_message'])) {
                    return [];
                }
                $ticketData = $response['data'] ?? [];
                if (is_array($ticketData)) {
                    foreach ($ticketData as $key => $value) {
                        $ticketData[$key]['attachments'] = '';
                    }
                    return $ticketData;
                }
            }
            return [];
        } catch (\Throwable $th) {
            return [];
        }
    }

    public static function getForm()
    {
        return [
            Hidden::make('id'),
            TextInput::make('name')->label('Subject')->required()->columnSpan(1),
            TextInput::make('phone_primary')->label('Mob No.')->required()->columnSpan(1)->tel()->telRegex('/^[+]*[(]{0,1}[0-9]{1,4}[)]{0,1}[-\s\.\/0-9]*$/'),
            Textarea::make('problem_observed')->columnSpanFull(),
            FileUpload::make('attachments')->image()
                ->multiple()
                ->columnSpanFull()
                ->getUploadedFileNameForStorageUsing(
                    fn(TemporaryUploadedFile $file): string => (string) str($file->getClientOriginalName()),
                ),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            TicketStats::class,
        ];
    }

    public static function assignedStatus()
    {
        return ['New', 'Assigned', 'Reopen'];
    }

    public static function inProcessStatus()
    {
        return ['In Process', 'Customer Side Pending', 'Pending', 'Under Observation', 'OEM Escalated'];
    }


    public static function closedStatus()
    {
        return ['Rejected', 'Close Request', 'Dupe Closed', 'Resolved', 'Closed'];
    }

    public static function getInfoList()
    {
        return [

            Split::make([

                Section::make('Basic Details')
                    ->icon('heroicon-o-ticket')

                    ->schema([
                        TextEntry::make('ticket_number')
                            ->copyable()
                            ->weight(FontWeight::Bold),

                        TextEntry::make('name')
                            ->label('Subject'),

                        TextEntry::make('status')->badge(),

                        // TextEntry::make('tally_verson_c')
                        // ->label('Tally version')
                        // ->badge()->color('success'),

                        TextEntry::make('support_mode'),

                        TextEntry::make('assigned_user_id_name')
                            ->label('Assigned to'),

                    ])->columns(2),

                Section::make('Ticket Timeline ')
                    ->icon('heroicon-o-calendar-days')
                    ->schema([

                        TextEntry::make('due_date')->label('Resolution Date')
                            ->weight(FontWeight::Bold)
                            ->tooltip(function (TextEntry $component): ?string {
                                $state = $component->getState();
                                return Carbon::parse(strtotime($state))->format('Y-m-d') ?? '';
                            })
                            ->date(),

                        TextEntry::make('created_at')
                            ->tooltip(function (TextEntry $component): ?string {
                                $state = $component->getState();
                                return Carbon::parse(strtotime($state))
                                    ->setTimezone("Asia/Kolkata")
                                    ->format('Y-m-d h:i:s A');
                            })
                            ->since(),

                        TextEntry::make('updated_at')
                            ->tooltip(function (TextEntry $component): ?string {
                                $state = $component->getState();
                                return Carbon::parse(strtotime($state))
                                    ->setTimezone("Asia/Kolkata")
                                    ->format('Y-m-d h:i:s A');
                            })
                            ->since(),

                    ])->grow(false),

            ])

                ->from('sm')->columnSpanFull(),

            Section::make('Resolution')->schema([
                TextEntry::make('problem_observed'),
                TextEntry::make('root_cause'),
                TextEntry::make('resolution'),

            ])->columns(3)->collapsible(),

            Section::make('Attachment')->schema([
                ImageEntry::make('attachments')
                    ->hiddenLabel()
                    ->checkFileExistence(false)
                    ->height(250)
            ])
        ];
    }
}

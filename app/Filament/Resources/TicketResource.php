<?php

namespace App\Filament\Resources;

use File;
use Filament\Tables;
use App\Models\Ticket;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use App\Filament\Resources\TicketResource\Pages;
use Filament\Pages\Concerns\ExposesTableToWidgets;

class TicketResource extends Resource
{
    use ExposesTableToWidgets;
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema(Ticket::getForm());
    }

    public static function table(Table $table): Table
    {
        return $table
                ->columns([
                    TextColumn::make('ticket_number')
                        ->searchable()
                        ->sortable()
                        ->alignLeft(),

                    TextColumn::make('name')
                        ->searchable()
                        ->sortable()
                        ->wrap(),

                    TextColumn::make('status')
                        ->badge()
                        ->sortable()
                        ->searchable(),

                    TextColumn::make('support_mode')
                        ->sortable()
                        ->searchable()
                        ->limit(30),

                    TextColumn::make('due_date')->date()
                        ->sortable()
                        ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getOpenTicket(): array
    {
        return Ticket::whereNotIn('status',Ticket::closedStatus() )->get();
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        $model = $infolist->record;

        $currentUser = Auth::user();

        $entryDetailResponse = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $currentUser->token,
            'Content-Type' => 'application/json',
        ])->post(env('ADMIN_URL') . 'api/v1/getentry-detail', [
            "rest_data" => [
                "action" => "show",
                "module_name" => "Ticket",
                "id" => $model['id'],
                "select_fields" => [],
                "select_relate_fields" => [
                    [
                        "name" => "notes",
                        "is_module" => false,
                        "value" => [
                            "name",
                            "description",
                            "parent_type",
                            "assigned_user_id",
                            "id",
                            "created_at",
                            "updated_at",
                            "module_id",
                            "module_name",
                            "filename"
                        ]
                    ]
                ]
            ]
        ]);
        $notesIds = [];
        $imagePaths = [];
        if ($entryDetailResponse->successful())
        {
            $notesRelationships = $entryDetailResponse['entry_list']['relationship_list'];

            foreach ($notesRelationships as $relationshipRecord) {
                if ($relationshipRecord['name'] == 'notes') {
                    $notes = Arr::map($relationshipRecord['records'], function ($item) {
                        $noteData = [];
                        foreach ($item as $key => $value) {
                            $noteData[$value['name']] = $value['value'];
                        }
                        $noteData = Arr::only($noteData, 'id');
                        return $noteData;
                    });
                    array_push($notesIds, $notes);
                }
            }
            $flattenedNotesIds = array_merge(...$notesIds);

            foreach ($flattenedNotesIds as $key => $noteId) {

                $noteDownloadResponse = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $currentUser->token,
                    'Content-Type' => 'application/json',
                ])->post(env('ADMIN_URL') . 'api/v1/get-notedownload', [
                    "rest_data" => [
                        "id" => $noteId['id'],
                        "file_id" => '',
                    ]
                ]);

                if ($noteDownloadResponse->successful()) {
                    $noteData = $noteDownloadResponse->json()['entry_list'];
                    foreach ($noteData['file'] as $key => $value) {
                        $imageData = base64_decode($value['base64_string']);
                        $filename = $value['filename'];
                        $directory = public_path('storage/');
                        if (!is_dir($directory)) {
                            mkdir($directory, 0777, true);
                        }
                        file_put_contents($directory . $filename, $imageData);
                        array_push($imagePaths, $filename);
                    }
                }
            }
        }
        $model['attachments'] = $imagePaths;
        return $infolist->schema(Ticket::getInfoList());
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
            'view' => Pages\View::route('/{record}'),

        ];
    }

    public static function editActionAPI($record,$data)
    {
        try {
            $user = Auth::user();
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '. $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL').'api/v1/setentry-update', [
                "rest_data" => [
                    "module_name" => "Ticket",
                    "id" =>  $record->id,
                    "name_value_list" => $data
                ]
            ]);

            if($response->successful())
            {
                $response = $response->json();
                $moduleId = $response['id'];
                $attachFile = $data['attachments'];
                TicketResource::setAttachmentAPI($attachFile,$user,$moduleId);

            }

        } catch (\Throwable $th) {
                Notification::make()
                ->title('Something went Wrong')
                ->danger()
                ->send();
        }

        return $record;
    }

    public static function createActionAPI($data,$inputData)
    {
        try {
            $user = Auth::user();
            $response =  Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '. $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL').'api/v1/setentry-create', [
                "rest_data" => [
                    "module_name" => "Ticket",
                    "name_value_list" => $data
                ]
            ]);

            if($response->successful())
            {
                $response = $response->json();
                $moduleId = $response['id'];
                $attachFile = $inputData['attachments'];

                TicketResource::setAttachmentAPI($attachFile,$user,$moduleId);

            }

        } catch (\Throwable $th) {
                Notification::make()
                ->title('Something went Wrong')
                ->danger()
                ->send();
        }

        return $data;
    }

    public static function setAttachmentAPI($attachFile,$user,$moduleId)
    {
        if(!empty($attachFile))
        {
            $fileStoragePath = storage_path('/app/public/');
            $attachment = [];
            $i = 0;

            foreach($attachFile as $attachFileName)
            {
                $file = $fileStoragePath.$attachFileName;
                $filePath =  File::get($file);

                $attachment[$i]['filename'] = $attachFileName;
                $attachment[$i]['base64_string'] = base64_encode($filePath);

                $i++;
            }

           $attachResponse =  Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer '. $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL').'api/v1/set-relationship', [
                "rest_data" => [
                    "action" => "set_relationship",
                    "module_name" => "Note",
                    "deleted" => 0,
                    "name_value_list" => [
                        "name" => $attachFileName,
                        "description" => "",
                        "flex_relate" => [
                            "moduleName" => "Ticket",
                            "moduleId" => $moduleId,
                        ],
                        "filename" => $attachment,
                        "assigned_user_id" => "1",
                        "teamsSet" => "1",
                    ],
                ],
            ]);

            if($attachResponse->successful())
            {
                Notification::make()
                ->title('Image is Upload Successful')
                ->success()
                ->send();
            }else
            {
                Notification::make()
                ->title('Something went Wrong,Retry to Upload Image again')
                ->danger()
                ->send();
            }
        }else
        {
            Notification::make()
            ->title('No Image is Attach')
            ->info()
            ->send();
        }
    }
}

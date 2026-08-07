<?php

namespace App\Filament\Resources\BackupResource\Pages;

use App\Filament\Resources\BackupResource;
use App\Services\BackupService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ListRecords;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListBackups extends ListRecords
{
    protected static string $resource = BackupResource::class;
    public $email;

    protected function getHeaderActions(): array
    {
        return [
            /* Backup logs download upto 30 days. */
            Action::make('Download More')
                ->icon('heroicon-m-arrow-down-tray')
                ->label('Download Logs')
                ->tooltip('Select the custom date range or choose a predefined option to download history/logs.')
                ->form(function () {
                    return [
                        Select::make('export_option')
                            ->label('Select days to download')
                            ->native(false)
                            ->helperText('Select the number of days you want to get the history/logs. They will only be downloaded in .xlsx format.')
                            ->options([
                                'last_7_days' => 'Last 7 days',
                                'last_15_days' => 'Last 15 days',
                                'last_30_days' => 'Last 30 days',
                            ])->required(),
                    ];
                })->action(function (array $data) {
                    $daysMap = [
                        'last_7_days' => 7,
                        'last_15_days' => 15,
                        'last_30_days' => 30,
                    ];
                    $startDate = Carbon::today()->subDays($daysMap[$data['export_option']]);
                    $endDate = Carbon::today();
                    $response = BackupService::sendBackupLogRequest($startDate->format('Y-m-d'), $endDate->format('Y-m-d'));
                    if ($response['status'] ?? null == 200) {
                        $csvContent = $this->generateCsv($response['response_data']);
                        return new StreamedResponse(function () use ($csvContent) {
                            echo $csvContent;
                        }, 200, [
                            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'Content-Disposition' => 'attachment; filename="Backup.csv"',
                        ]);
                    }
                }),
        ];
    }

    private function generateCsv(array $logs): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, ['Backup ID', 'Company name', 'URL', 'Backup Status', 'Backup Date Time']);
        foreach ($logs as $log) {
            fputcsv($handle, [
                $log['id'],
                $log['name'],
                $log['sugam_url'],
                $log['backup_status_c'],
                $log['snapshot_datetime_c'],
            ]);
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return $csvContent;
    }
}

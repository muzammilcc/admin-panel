<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Notifications\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class BackupService
{

    public static function getBackUpList($model)
    {
        try {
            $user = Auth::user();
            $userData = $user->user_data;
            $snapshot_id = $model['id'];
            $backup_path =  self::insertDoubleBackslash($model['repo_path_c']);
            $snapshot_datetime =  $model['snapshot_datetime_c'];
            $companyName = $userData['account_name'];
            $tocUrl = $userData['sugam_url'];
            $serverSelection = $userData['toc_server_ip_c'];
            $url = "http://$serverSelection:7651/api/create-account/";
            $response = Http::timeout(180)->withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY')
            ])->asForm()->post($url, [
                'BackupList' => true,
                'snapshot_id' => $snapshot_id,
                'backup_path' => $backup_path,
                'snapshot_datetime' => $snapshot_datetime,
                'companyName' => $companyName,
                'toc_url' => $tocUrl,
                'serverSelection' => $serverSelection
            ]);
            if ($response->successful()) {
                $tableData = $response->json()['response_data'];
                $formattedArray = [];
                foreach ($tableData['backup_list'] as $key => $value) {
                    $formattedArray[] = [
                        'id' => $key,
                        'name' => $value,
                        'snapshot_id' => $tableData['snapshot_id'],
                        'backup_path' => $tableData['backup_path'],
                        'snapshot_datetime' => $tableData['snapshot_datetime'],
                        'companyName' => $tableData['companyName'],
                        'toc_url' => $tableData['toc_url'],
                        'serverSelection' => $tableData['serverSelection'],
                    ];
                }
                return self::paginate($formattedArray);
            }
            Notification::make()->title($response->json()['message'] ?? 'Contact To Support Team')->danger()->send();
            return false;
        } catch (\Throwable $th) {
            Log::error('Error Unable to list data: ' . $th->getMessage());
            Notification::make()->title('Unable to list data, Please Contact To Support Team')->danger()->seconds(15)->send();
        }
    }

    public static function restoreBackup($data)
    {
        try {
            $user = Auth::user();
            $userData = $user->user_data;
            $snapshot_id = $data['snapshot_id'];
            $backup_name = Session::get('backup_name');
            $backup_path = $data['backup_path'];
            $data_path = $data['name'];
            $snapshot_datetime = $data['snapshot_datetime'];
            $serverSelection = $userData['toc_server_ip_c'];
            $companyName = $userData['account_name'];
            $tocUrl = $userData['sugam_url'];
            $url = "http://$serverSelection:7651/api/create-account/";
            $response = Http::timeout(300)->withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY')
            ])->asForm()->post($url, [
                "BackupRestore" => true,
                "snapshot_id" => $snapshot_id,
                "backup_name" => $backup_name,
                "backup_path" => $backup_path,
                'data_path' => $data_path,
                "snapshot_datetime" => $snapshot_datetime,
                "companyName" => $companyName,
                "toc_url" => $tocUrl,
                "serverSelection" => $serverSelection,
            ]);
            if ($response->successful()) {
                Notification::make()->title('Success')->body('Your data backup has been successfully restored. You can access Data from the Filemanager/Restore location.')->success()->seconds(15)->send();
                return true;
            } else {
                Notification::make()->title('Error')->body('Unable to restore data, Please Contact To Support Team')->danger()->send();
                return false;
            }
        } catch (\Throwable $th) {
            Log::error('Error Unable to restore data: ' . $th->getMessage());
            Notification::make()->title('Unable to restore data, Please Contact To Support Team')->danger()->seconds(15)->send();
        }
    }

    public static function sendBackupLogRequest($start_date = "", $end_date = "")
    {
        try {

            $toc_url = Auth::user()->user_data['sugam_url'];
            $data = [
                'get_seven_backups' => true,
                'toc_url' => $toc_url,
                'start_date' => $start_date,
                'end_date' => $end_date
            ];
            $url = "https://sugamregister.tallycloud.in/api/";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/x-www-form-urlencoded',
                'Authorization-Sugam: ' . env('SUGAM_API_KEY'),
            ]);
            $response = curl_exec($ch);
            if ($response === false) {
                $error = curl_error($ch);
                curl_close($ch);
                return ['status' => 'error', 'message' => $error];
            }
            curl_close($ch);
            $decodedResponse = json_decode($response, true);
            return $decodedResponse;
        } catch (\Throwable $th) {
            return [];
        }
    }

    public static function configureURLAddress($url)
    {
        try {
            Log::channel('google_drive')->info("Function called for configureURLAddress", [
                'parameters' => $url
            ]);
            $user = Auth::user();
            $user_data = $user->user_data;
            $username = $user_data['name'];
            $serverSelection = $user_data['toc_server_ip_c'];
            $output = [];

            $url_code = null;
            if (isset($url)) {
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $parsedUrl = parse_url($url, PHP_URL_QUERY);
                    parse_str($parsedUrl, $queryParams);
                    $url_code = $queryParams['code'] ?? null;
                } else {
                    $url_code = $url;
                }
            }

            $app_path = env('SCRIPTS_PATH');

            Log::channel('google_drive')->info('Sending params to backup config script', [
                'drive_code' => true,
                'username' => $username,
                'serverSelection' => $serverSelection,
                'app_path' => $app_path,
                'auth_code' => $url_code
            ]);

            $script_output = exec("sudo -u enjay " . $app_path . "/app/scripts/backupconfig.sh drive_code '$username' '$serverSelection' '$app_path' '$url_code' 2>&1", $output, $result_code);

            Log::channel('google_drive')->info('backup config output', [
                'output' => $output,
                'return_code' => $result_code
            ]);

            return ($output == true) ? true : false;
        } catch (\Throwable $th) {
            Log::channel('google_drive')->error('Rclone configuration failed in server while configuring.', [
                'errors' => $th->getMessage()
            ]);
            Notification::make()->title('Unable to configure email address, Please Contact To Support Team')->danger()->seconds(15)->send();
            return false;
        }
    }

    public static function saveCronJobs(array $backupTimes)
    {
        Log::channel('google_drive')->info("Function called for saveCronJobs", [
            'parameters' => $backupTimes
        ]);

        $cronEntries = [];
        foreach ($backupTimes as $time) {
            $timeParts = explode(':', $time);
            $minute = $timeParts[1];
            $hour = $timeParts[0];

            $cronEntries[] = "$minute $hour";
        }

        try {
            $user = Auth::user();
            $userData = $user->user_data;
            $serverSelection = $userData['toc_server_ip_c'];

            $companyName = $userData['account_name'];
            $tocUrl = $userData['sugam_url'];
            $adminName = $userData['name'];
            $url = "http://$serverSelection:7651/api/create-account/";

            $data = [
                "ScheduleJob" => true,
                "companyName" => $companyName,
                "toc_url" => $tocUrl,
                "adminName" => $adminName,
                "schedulerTime" => $cronEntries,
                "serverSelection" => $serverSelection,
            ];
            Log::channel('google_drive')->info("Sending params to API at [$url] ", [$data]);

            $response = Http::timeout(300)->withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY')
            ])->asForm()->post($url, $data);

            $c = array_map(function ($t) {
                [$m, $h] = explode(' ', $t);
                return sprintf("%02d:%02d", $h, $m);
            }, $cronEntries);
            $T = implode(', ', $c);

            if ($response->successful()) {
                // Log successful response
                Log::channel('google_drive')->info('Google Drive backup scheduled successfully.', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                    'scheduled_time' => $T,
                ]);
                Notification::make()->title("Your Google Drive backup has been scheduled for the following time(s): $T")->success()->seconds(30)->send();
            } elseif ($response->status() === 400) {
                // Log specific error case for status 400
                Log::channel('google_drive')->error('Bad Request: Data path not found on server.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                Notification::make()->title('Bad Request: Data path not found on server please try again or Contact To Support Team.')->danger()->seconds(30)->send();
            } else {
                // Log generic error case for other failures
                Log::channel('google_drive')->error('Failed to schedule Google Drive backup.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                Notification::make()->title('Unable to set schedular please try again or Contact To Support Team')->danger()->seconds(30)->send();
            }
        } catch (\Throwable $th) {
            Log::channel('google_drive')->error('Error Unable to set schedular: ' . $th->getMessage());
            Notification::make()->title('Unable to set schedular please try again or Contact To Support Team')->danger()->seconds(15)->send();
        }
    }

    private static function insertDoubleBackslash($backup_path)
    {
        $pattern = '/(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})(.*)/';
        $replacement = '$1\\\\$2';
        return preg_replace($pattern, $replacement, $backup_path);
    }

    private static function paginate(array $items, int $perPage = 10): LengthAwarePaginator
    {
        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $currentPageItems = array_slice($items, ($currentPage - 1) * $perPage, $perPage);
        $paginatedItems = new LengthAwarePaginator($currentPageItems, count($items), $perPage);
        $paginatedItems->setPath(request()->url());
        return $paginatedItems;
    }
}

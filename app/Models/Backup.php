<?php

namespace App\Models;

use App\Services\BackupService;
use Sushi\Sushi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Session;

class Backup extends Model
{
    use HasFactory, Sushi;
    protected $casts = [
        'id' => 'string',
    ];

    public function getRows()
    {
        try {
            $response = BackupService::sendBackupLogRequest();
            $name = $response['response_data'][0]['name'];
            Session::put('backup_name', $name);
            return $response['response_data'];
        } catch (\Throwable $th) {
            return [];
        }
    }

    // public function getRows()
    // {
    //     try {
    //         $user = Auth::user();
    //         $accountId = $user->user_data['account_id'] ?? '';
    //         $startDateTime = Carbon::now()->subDays(7)->format('Y-m-d') . " 00:00:00";
    //         $endDateTime = Carbon::now()->format('Y-m-d') . " 23:59:59";

    //         // $userQuery = "(account_id = '".$accountId."') AND (sugam_backups.created_at BETWEEN '".$startDateTime."' AND '". $endDateTime."')" ?? '';
    //         $userQuery = "(account_id = '".$accountId."')" ?? '';
    //         $response = Http::withHeaders([
    //             'Accept' => 'application/json',
    //             'Authorization' => 'Bearer '. $user->token,
    //             'Content-Type' => 'application/json',
    //         ])->post(env('ADMIN_URL').'api/v1/getentry-list-new', [
    //                 "rest_data" => [
    //                     "module_name" => "SugamBackup",
    //                     "max_result" => 25,
    //                     "sort" => "updated_at",
    //                     "order_by" => "DESC",
    //                     "query" => $userQuery,
    //                     "favorite" => false,
    //                     "save_search" => false,
    //                     "save_search_id" => null,
    //                     "assigned_user_id" => null,
    //                     "advance_search" => false,
    //                     "advance_search_json" => null,
    //                     "multi_initial_filter" => null,
    //                     "name_value_list" => [
    //                         "select_fields" => [
    //                             'id',
    //                             'name',
    //                             'backup_time',
    //                             'restored_at',
    //                             'is_restored',
    //                             'server_ip',
    //                             'hypervisor_ip',
    //                             'sugam_url',
    //                             'assigned_user_id',
    //                             'created_at',
    //                             'updated_at',
    //                             'snapshot_datetime_c',
    //                             'backup_status_c',
    //                             'snapshot_id_c',
    //                             'backup_path_c'
    //                         ]
    //                     ]
    //                 ],
    //                 "page"=> "0"
    //         ]);
    //         if ($response->successful()) {
    //             $response = $response->json();

    //             if (isset($response['error_message'])) {
    //                 return [];
    //             }
    //             return $response['data'];
    //         }



    //     } catch (\Throwable $th) {
    //         return [];
    //     }
    // }
}

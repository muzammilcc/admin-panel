<?php

namespace App\Services;

use App\Models\SugamUser;
use App\Models\User;
use Exception;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SugamTallyAPI
{
    public static function tallyInstallation($tallyUpdatedVersion, array $multiple_tally = [])
    {
        $user = Auth::user();
        $userDetails = $user['user_data'];
        $companyName = $userDetails['account_name'] ?? '';
        $adminName = $userDetails['name'] ?? '';
        // $tally1 = $userDetails['tally_version'] ?? '';
        $serverSelection = $userDetails['toc_server_ip_c'] ?? '';
        $tocUrl = $userDetails['sugam_url'] ?? '';
        $accountID = $userDetails['account_id'] ?? '';
        $updatedTallyVersion = [
            'tally_version_c' => $tallyUpdatedVersion,
        ];
        $tallyData = [
            "customerUrl" => $tocUrl,
            "serverIP" => $serverSelection,
            "problemType" => "TallyUpgrade",
            "adminName" => $adminName,
            "odbcPort" => "",
            "companyNameInput" => $companyName,
            "newTallyVersion" => $tallyUpdatedVersion,
            "assignedUser" => "Sugam Admin Panel User"
        ];
        if (!empty($multiple_tally)) {
            $tallyData = [
                "MultipleVersionUpgrade" => true,
                "assignedUser" => "Sugam Admin Panel User",
                "customerUrl" => $tocUrl,
                "serverIP" => $serverSelection,
                "newVersion" => $tallyUpdatedVersion,
                "selectedDirectories" => json_encode($multiple_tally), // IMPORTANT FIX
            ];
        }
        $url = "http://$serverSelection:7651/api/support-mode/";
        try {
            $response = Http::timeout(180)->withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY'),
            ])->asForm()->post($url, $tallyData);
            
            Log::info("Server side response" , [ 
                'tallyData' => $tallyData,
                'response' => $response,
                'url' => $url 
            ]);
            if ($response['status'] == 200) {
                if (!empty($response->json()) && isset($response['response_data'])) {
                    $updateTallyResponse = Http::timeout(180)->withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => 'Bearer ' . $user->token,
                        'Content-Type' => 'application/json',
                    ])->post(env('ADMIN_URL') . 'api/v1/setentry-update', [
                        "rest_data" => [
                            "module_name" => "Account",
                            "id" => $accountID,
                            "name_value_list" => $updatedTallyVersion,
                        ],
                    ]);
                                        
                    if ($updateTallyResponse->successful()) {
                        User::where('id', $user['id'])->update(['user_data->tally_version' => $tallyUpdatedVersion]);
                        Notification::make()->title(__('Sucessfuly!!'))->body('Your new Tally Version ' . $tallyUpdatedVersion . ' is successful Update and Installed.')->success()->send();
                    } else {
                        Notification::make()->title(__('Sucessfuly!!'))->body('Your new Tally Version ' . $tallyUpdatedVersion . ' is Installed.')->success()->send();
                    }
                    return true;
                }
            } else if ($response['status'] == 201) {
                $responseData = $response->json();
                $tally = $responseData['error']['tally'];
                return [
                    'needs_selection' => true,
                    'tally_list' => $tally,
                ];
            } else {
                Notification::make()->title($response->json()['message'] ?? 'Contact To Support Team')->body($response->json()['error'] ?? 'Contact To Support Team')->danger()->persistent()->send();
            }

            return false;
        } catch (Exception $e) {
            Log::error('Error in tallyInstallation() version upgrade/downgrade : ' . $e->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Error in installing tally version. Please try again.')->danger()->send();
            return false;
        }
    }

    public static function allUserLogout($logoutUsers, $isMassAction, $loginAlert = "")
    {
        $logoutUser = [];

        if (!empty($loginAlert)) {
            $tocUrl = $loginAlert[0];
            $logoutUser = [['userName' => $loginAlert[1]]];
            $companyName = $loginAlert[1];
            $serverSelection = $tocUrl;
        } else {
            foreach ($logoutUsers as $users) {
                array_push($logoutUser, ['userName' => $users]);
            }
            $user = Auth::user();
            $userData = $user->user_data;
            $companyName = $userData['account_name'];
            $tocUrl = $userData['sugam_url'];
            $serverSelection = $userData['toc_server_ip_c'];
        }

        $apiKey = env('SUGAM_API_KEY');
        $ch = curl_init();
        $url = "http://$serverSelection:7651/api/create-account/";
        try {
            $data = array(
                'LogoutUsers' => true,
                'companyName' => $companyName,
                'toc_url' => $tocUrl,
                'serverSelection' => $serverSelection,
                'userName' => $logoutUser,
            );
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Content-Type: application/x-www-form-urlencoded',
                    'Authorization-Sugam: ' . $apiKey,
                )
            );
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            $response = curl_exec($ch);
            if ($response === false) {
                Notification::make()->title(__('Contact To Support Team'))->danger()->send();
            } else {
                if ($isMassAction) {
                    Notification::make()->title(__('All Users are Logout'))->success()->send();
                }
                Notification::make()->title(__('Selected Users are Logout'))->success()->send();
            }

            curl_close($ch);
            return true;
        } catch (\Throwable $th) {
            Notification::make()->title('Contact To Support Team')->danger()->send();
            return true;
        }
    }

    public static function forgetPassword($userPasswordData, $type, $accountData)
    {

        $serverSelection = $companyName = '';
        $tocUrl = url()->previous();

        if ($accountData) {
            $companyName = $accountData['account_name'];
            $tocUrl = $accountData['sugam_url'];
            $serverSelection = $accountData['tally_server'];
        }

        if ($type == 'user') {
            $user = Auth::user();
            $userData = $user->user_data;
            $companyName = $userData['account_name'];
            $tocUrl = $userData['sugam_url'];
            $serverSelection = $userData['toc_server_ip_c'];
        }
        $sugamResponse = [
            'status' => 404,
            'redirect_url' => $tocUrl
        ];
        if (!empty($serverSelection) && !empty($companyName) && !empty($tocUrl) && !empty($userPasswordData)) {
            $url = "http://$serverSelection:7651/api/create-account/";
            try {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/x-www-form-urlencoded',
                    'Authorization-Sugam' => env('SUGAM_API_KEY'),
                ])->asForm()->post($url, [
                    'ForgotPassword' => true,
                    'companyName' => $companyName,
                    'toc_url' => $tocUrl,
                    'serverSelection' => $serverSelection,
                    'userName' => $userPasswordData,
                ]);
                if ($response->successful()) {
                    if ($type == 'admin') {
                        $sugamResponse['status'] = 200;
                        return $sugamResponse;
                    }
                    Notification::make()->title(__('Password has been updated successfully '))->success()->send();
                    return true;
                } else {
                    if ($type == 'admin') {
                        $sugamResponse['status'] = 299;
                        return $sugamResponse;
                    }
                    Notification::make()->title('Contact To Support Team')->danger()->send();
                    return  true;
                }
            } catch (\Throwable $th) {
                if ($type == 'admin') {
                    $tocUrl = url()->previous();
                    $sugamResponse['redirect_url'] = $tocUrl;
                    return  $sugamResponse;
                }
                Notification::make()->title('Contact To Support Team')->danger()->send();
                return  true;
            }
        }

        if ($type == 'admin') {
            $tocUrl = url()->previous();
            $sugamResponse['redirect_url'] = $tocUrl;
            return $sugamResponse;
        }
        Notification::make()->title('Contact To Support Team')->danger()->send();
        return true;
    }

    public static function saveExportData($exporttype)
    {
        $user = Auth::user();
        $userDetails = $user['user_data'];

        $account_id = $userDetails['account_id'];
        $export_type = ($exporttype == '1') ? 'local' : 'remote';
        $companyName = $userDetails['account_name'] ?? '';
        $serverSelection = $userDetails['toc_server_ip_c'] ?? '';
        $tocUrl = $userDetails['sugam_url'] ?? '';

        $url = "http://$serverSelection:7651/api/create-account/";
        try {
            $response = Http::timeout(120)->withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY'),
            ])->asForm()->post($url, [
                'SetExportPath' => true,
                'companyName' => $companyName,
                'serverSelection' => $serverSelection,
                'toc_url' => $tocUrl,
                'exporttype' => $export_type,
            ]);

            if ($response->successful()) {
                User::where('id', Auth::user()->id)->update(['export_type' => $export_type]);
                $export_response = self::saveAddonRemoteServer('export_type_c', $exporttype, $account_id, true);
                if ($export_response['status'] == 200) {
                    Notification::make()->title('Success')->body('Your export path is now set to ' . $export_type)->success()->seconds(10)->send();
                } else {
                    Notification::make()->title('Failed')->body('Failed to set export path please try again.')->danger()->seconds(10)->send();
                }
            } else {
                Notification::make()->title('Failed to set export path please try again.')->danger()->seconds(10)->send();
            }
        } catch (Exception $e) {
            Log::error('Error in saveExportData() Error while updating export: ' . $e->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred while setting export path.')->danger()->send();
            return false;
        }
    }

    public static function saveUserIPtoRemote($valid_ip_address, $usersID, $message)
    {

        try {
            if (empty($usersID)) {
                Log::info("User id found emtpy exiting the script");
                Notification::make()->title(__('Error'))->body("IPs $message failed")->danger()->seconds(10)->send();
                return false;
            }

            $data = [
                'rest_data' => [
                    'module_name' => 'SugamUser',
                    'name_value_list' => [
                        'mass-update' => [
                            [
                                'name' => 'ip_allowed_1',
                                'value' => $valid_ip_address
                            ]
                        ],
                        'selected_ids' => $usersID,
                        'action' => 'mass-update'
                    ]
                ]
            ];
            $user = Auth::user();
            $id = $user->id;
            $actName = $user->user_data['account_name'];
            $name = $user->name;
            $sugam_url = $user->sugam_url;

            Log::info("User [ID: [$id], Name: [$name], Account Name: [$actName]] has [IP Restriction: $message] from the URL [$sugam_url]");
            Log::info($data, ['URL' => env('ADMIN_URL') . 'api/v1/mass-action']);

            $response = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => 'Bearer ' . $user->token, 'Content-Type' => 'application/json',])->post(env('ADMIN_URL') . 'api/v1/mass-action', $data);
            if ($response->successful()) {
                Notification::make()->title(__('Success'))->body("IPs $message successfully")->success()->seconds(10)->send();
            } else {
                Notification::make()->title(__('Error'))->body("IPs $message failed")->danger()->seconds(10)->send();
            }
        } catch (\Throwable $th) {
            Log::error('Error in saveUserIPtoRemote() adding IPs on server side : ' . $th->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
            return false;
        }
    }

    public static function installAddons($addon_name, $addon_action)
    {
        $user = Auth::user();
        $adminName = isset($user['user_name']) ? $user['user_name'] : $user['name'];

        $userDetails = $user['user_data'];
        $account_id = $userDetails['account_id'];
        $addon_value = ($addon_action == true) ? '1' : '0';
        $companyName = $userDetails['account_name'] ?? '';

        $serverSelection = $userDetails['toc_server_ip_c'] ?? '';
        $tocUrl = $userDetails['sugam_url'] ?? '';

        $url = "http://$serverSelection:7651/api/create-account/";
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY'),
            ])->timeout(120)->asForm()->post($url, [
                'AddonsRequest' => true,
                'companyName' => $companyName,
                'toc_url' => $tocUrl,
                'adminName' => $adminName,
                'serverSelection' => $serverSelection,
                'addons_name' => $addon_name,
                'addon_action' => $addon_action,
            ]);

            $message = $addon_value == 1 ? " installed " : " uninstalled ";

            if ($response->successful()) {
                $save_data_response = self::saveAddonRemoteServer($addon_name == 'BizApp' ? 'biz_analyst_c' : 'credflow_c', $addon_action, $account_id, true);
                if ($save_data_response['status'] == 200) {
                    Notification::make()->title(strtoupper($addon_name))->body($addon_name . $message . 'successfully')->success()->send();
                    User::where('id', Auth::user()->id)->update([$addon_name => $addon_value]);
                } else {
                    Log::error('Error in install_addons() adding addon on server side : ');
                    Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
                }
            } else {
                Notification::make()->title(__('Contact To Support Team'))->body('Failed to ' . $message . $addon_name)->danger()->send();
            }
        } catch (\Throwable $th) {
            Log::error('Error in saveUserIPtoRemote() adding IPs on server side : ' . $th->getMessage());
            Notification::make()->title(__('Contact To Support Team'))->body('Request Timeout occurred.')->danger()->send();
        }
    }

    public static function saveAddonRemoteServer($addon_key, $addon_value, $account_id, $url_c = false)
    {
        try {
            if ($url_c) {
                $data = [
                    "rest_data" => [
                        "module_name" => "Account",
                        "id" => $account_id,
                        "maping_records_upadate" => false,
                        "mapping_parent_fields" => [],
                        "name_value_list" => [
                            $addon_key => $addon_value
                        ]
                    ]
                ];
                $user = Auth::user();
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $user->token,
                    'Content-Type' => 'application/json',
                ])->timeout(120)->post(env('ADMIN_URL') . 'api/v1/setentry-update', $data);
            } else {
                $data = [
                    "module_name" => "Account",
                    "field_name_list" => [
                        $addon_key => $addon_value,
                        "attach" => [
                            "id" => $account_id
                        ]
                    ]
                ];
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . env('CRM_API_KEY'),
                    'Content-Type' => 'application/json',
                ])->timeout(120)->post(env('ADMIN_URL') . 'api/v1/save-data', $data);
            }

            if ($response->successful()) {
                return $response->json();
            } elseif ($response->clientError()) {
                return response()->json(['error' => 'Client error occurred'], 400);
            } elseif ($response->serverError()) {
                return response()->json(['error' => 'Server error occurred'], 500);
            } else {
                return response()->json(['error' => 'Unexpected error occurred'], $response->status());
            }
        } catch (\Illuminate\Http\Client\RequestException $e) {
            return response()->json(['error' => 'Request failed or timed out'], 504);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public static function getLiveStatusUsr($response)
    {
        $user = Auth::user();
        $adminName = isset($user['user_name']) ? $user['user_name'] : $user['name'];

        $userDetails = $user['user_data'];
        $companyName = $userDetails['account_name'] ?? '';

        $serverSelection = $userDetails['toc_server_ip_c'] ?? '';
        $tocUrl = $userDetails['sugam_url'] ?? '';

        $url = "http://$serverSelection:7651/api/create-account/";
        $usernames = array_column($response, 'name');

        try {
            $apiResponse = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY'),
            ])->timeout(120)->asForm()->post($url, [
                'GetUsrActiveStatus' => true,
                'companyName' => $companyName,
                'toc_url' => $tocUrl,
                'adminName' => $adminName,
                'serverSelection' => $serverSelection,
                'usernames' => json_encode($usernames),
            ]);

            if ($apiResponse->successful() && isset($apiResponse['response_data']['userStatuses'])) {
                $liveStatuses = $apiResponse['response_data']['userStatuses'];

                foreach ($response as &$user) {
                    $user['status'] = $liveStatuses[$user['name']] ?? 'Inactive';
                }
            } else {
                throw new \Exception('API response is not successful');
            }

            return $response;
        } catch (\Throwable $th) {
            foreach ($response as &$user) {
                $user['status'] = 'Inactive';
            }
            return $response;
        }
    }

    public static function loginAlert($action, $id, $flag = false)
    {
        $action = ($action == true) ? '1' : '0';
        $user = Auth::user();

        if ($flag) {
            $data = [
                'rest_data' => [
                    'module_name' => 'SugamUser',
                    'name_value_list' => [
                        'mass-update' => [
                            [
                                'name' => 'login_alert_c',
                                'value' => $action
                            ]
                        ],
                        'selected_ids' => $id,
                        'action' => 'mass-update'
                    ]
                ]
            ];

            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $user->token,
                'Content-Type' => 'application/json',
            ])->post(env('ADMIN_URL') . 'api/v1/mass-action', $data);

            if (!$response->successful()) {
                return false;
            }
        } else {
            $all_user_ids = SugamUser::pluck('id')->toArray();
            $responses = [];

            foreach ($all_user_ids as $user_id) {
                $data = [
                    "module_name" => "SugamUser",
                    "field_name_list" => [
                        "login_alert_c" => $action,
                        "email" => $id,
                        "attach" => [
                            "id" => $user_id
                        ]
                    ]
                ];
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . env('CRM_API_KEY'),
                    'Content-Type' => 'application/json',
                ])->post(env('ADMIN_URL') . 'api/v1/save-data', $data);
                $responses[] = $response->successful();
                if (!$response->successful()) {
                    return false;
                }
                sleep(1);
            }
            return !in_array(false, $responses);
        }
        return true;
    }
    
    public static function sendCloudRequest(array $additionalParams = [], $url)
    {
        $user = Auth::user();
        $user_data = $user['user_data'];
        $adminName = $user['user_name'] ?? $user['name'];
        $companyName = $user_data['account_name'] ?? '' ?? '';
        $tocUrl = $user['sugam_url'] ?? '';

        $serverSelection = $user_data['toc_server_ip_c'] ?? '';
        $commonData = [
            'companyName' => $companyName,
            'adminName' => $adminName,
            'toc_url' => $tocUrl,
            'serverSelection' => $serverSelection
        ];

        $postData = array_merge($additionalParams, $commonData);

        $apiResponse = Http::withHeaders([
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Authorization-Sugam' => env('SUGAM_API_KEY'),
        ])->timeout(180)->asForm()->post($url, $postData);

        return $apiResponse;
    }
}

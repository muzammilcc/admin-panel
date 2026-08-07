<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class ActivateTally
{

    public static function getActivateTally()
    {
        $user = Auth::user();
        $userData = $user->user_data;
        $userName = isset($userData['user_name']) ? $userData['user_name'] : $userData['name'];
        $companyName = $userData['account_name'];
        $tocUrl = $userData['sugam_url'];
        $toc_gateway_server_ip_c = $userData['toc_gateway_server_ip_c'];

        $accesServer = $userData['toc_server_ip_c'];
        $getRDPportGatewayServer_data = array(
            'getGatewayCompDetail' => true,
            'gateway_server_ip' => $toc_gateway_server_ip_c,
            'toc_url' => $tocUrl,
            'adminName' => $userName,
            'companyName' => $companyName,
            'accesServer' => $accesServer
        );

        $url = "http://$toc_gateway_server_ip_c:7651/api/create-account/";
        # fetch the gateway server details to connect with apache guacomole.
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
                'Authorization-Sugam' => env('SUGAM_API_KEY')
            ])->asForm()->timeout(30)->post($url, $getRDPportGatewayServer_data);
        } catch (\Exception $e) {
            Notification::make()->title('Connection Error')->body('Unable to connect to the server. Please try again later or contact support.')->danger()->seconds(60)->send();
            return false;
        }
        Log::channel('api_logs')->info("API response for getGatewayCompDetail", [ 'api_output' => $response->json() ]);
        if ($response->successful()) {
            $gateway_server_details_res = $response['response_data'];

            if ($gateway_server_details_res['tallyversionchk'] ==  2) {
                Notification::make()->title('Multiple Version Found')->body('More than one Tally version is installed. Please contact support if the issue continues..')->warning()->seconds(60)->send();
                return false;
            }

            $createGuacamoleLnkData = [
                "CreateGatewayLink" => true,
                "company_name" => $gateway_server_details_res['companyName'],
                "gateway_server_ip" => $gateway_server_details_res['gateway_server_ip'],
                "gateway_server_port" => $gateway_server_details_res['getRDPport'],
                "gateway_adminName" => $gateway_server_details_res['adminName'],
                "tally_version" => $gateway_server_details_res['tallypath'],
                "client_folder" => $gateway_server_details_res['client_folder'],
                "tallyversionchk" => $gateway_server_details_res['tallyversionchk']
            ];

            $createGuacamoleLnk = "http://tcloud.tallycloud.in:7651/api/create-account/";
            $GuacamoleSvrRes = SugamTallyAPI::sendCloudRequest($createGuacamoleLnkData, $createGuacamoleLnk);
            Log::channel('api_logs')->info("API response for CreateGatewayLink guacomole", [ 'api_output' => $GuacamoleSvrRes->json() ]);
            if ($GuacamoleSvrRes->successful()) {
                $link_output = $GuacamoleSvrRes['response_data']['link'];

                if (filter_var(trim($link_output), FILTER_VALIDATE_URL)) {
                    return $link_output;
                }

                Notification::make()->title('Service Temporarily Unavailable')->body('We are unable to connect to the activation server right now. Please try again in a few minutes. If the problem persists, kindly contact our support team.')->danger()->seconds(60)->send();
            } else {
                // If success but missing redirect URL
                Notification::make()->title('Activation Failed')->body('The server responded successfully, but the required redirect information was not received. Please try again after 2 mins or contact support.')->danger()->seconds(60)->send();
            }
        } else {
            Notification::make()->title('Activation Failed')->body("Unable to process your request at the moment. Please try again later or contact support if the issue continues.")->danger()->seconds(60)->send();
        }


        return false;
    }
}

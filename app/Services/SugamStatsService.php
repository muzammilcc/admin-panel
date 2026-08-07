<?php

namespace App\Services;

class SugamStatsService
{
    public static function getLatestUserStats($username, $url)
    {
        try {
            $data = [
                'SyncSugamStats' => true,
                'username' => $username,
                'url' => $url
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
}

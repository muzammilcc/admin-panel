<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GoogleDriveController extends Controller
{
    public function Gdrive(Request $request)
    {
        $toc_url = $request['toc_url'];
        $companyname = $request['companyname'];
        $CompanyDir = $request['CompanyDir'];
        $adminname = $request['adminname'];
        $server_ip = $request['server_ip'];
        $app_path = env('SCRIPTS_PATH');

        Log::channel('google_drive')->info('API request found params', [
            'server_ip' => $server_ip,
            'companyname' => $companyname,
            'CompanyDir' => $CompanyDir,
            'adminname' => $adminname,
            'toc_url' => $toc_url,
            'app_path' => $app_path,
        ]);
        try {
            $script_output = exec("sudo -u enjay " . $app_path . "/app/scripts/backup.sh '$server_ip' '$companyname' '$CompanyDir' '$adminname' '$toc_url' '$app_path' 2>&1", $output, $result_code);
            // Log the output and result code in JSON format
            Log::channel('google_drive')->info('Script output from backup.sh:', [
                'output' => json_encode($output, JSON_PRETTY_PRINT),
                'return_code' => $result_code
            ]);

            // Return JSON-formatted response
            $response = [
                'success' => $result_code === 0,  // True if the script succeeded
                'output' => $output,
                'return_code' => $result_code
            ];

            // Encode the response as JSON and return it
            return response()->json($response);
        } catch (\Throwable $th) {
            Log::channel('google_drive')->error('Error executing GDrive script', [
                'error' => $th->getMessage(),
                'server_ip' => $server_ip,
                'companyname' => $companyname,
                'CompanyDir' => $CompanyDir,
                'adminname' => $adminname,
                'toc_url' => $toc_url,
                'app_path' => $app_path,
            ]);
            return response()->json(['error' => 'Failed to execute the Google Drive backup script.'], 500);
        }
    }
}

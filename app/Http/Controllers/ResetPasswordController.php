<?php

namespace App\Http\Controllers;

use App\Services\SugamTallyAPI;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $inputData = $request->toArray();
        $userData =  $inputData['userData'];
        $base64EncodedJson = explode("?0=",$userData);
        
        $base64EncodedJson = explode("&expiration",$base64EncodedJson['1']);
        $base64EncodedJson=  urldecode($base64EncodedJson['0']);
      
        $jsonString = base64_decode($base64EncodedJson);
        $userData = json_decode($jsonString,true);
       
        $userPasswordData[] = [
            'userName' => $userData['user_name'] ?? '',
            'Password' => $inputData['password'] ?? ''
        ];
        $sugamData = SugamTallyAPI::forgetPassword($userPasswordData,'admin',$userData);
        // dd($sugamData);
        if ($sugamData['status'] == 299) {
           return redirect()->away($sugamData['redirect_url'].'?pass_policy');  
        }
        elseif ($sugamData['status'] != 200) {
            return redirect()->away($sugamData['redirect_url'].'?failed_pass');  
        }
        return redirect()->away($sugamData['redirect_url'].'?success_pass');
      
      
    }
}

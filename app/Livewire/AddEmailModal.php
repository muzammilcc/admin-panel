<?php

namespace App\Livewire;

use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AddEmailModal extends Component
{

    public $email;
    public $loginEmail;
    public $GDEmail;
    public $email_forgot_pass;

    public function mount()
    {
        $this->loginEmail = Auth::user()->email;
        $this->GDEmail = Auth::user()->email_gd;
        $this->email_forgot_pass = Auth::user()->email_forgot_pass;
        $this->email = $this->email_forgot_pass ?: ($this->GDEmail ?? $this->loginEmail);

        if (request()->query('AddEmail') == true) {
            $this->dispatch('send_confirm_email_modal');
        }
        if (request()->query('AddEmailShowMsg') == true) {
            Notification::make()->title('Success')->body('Email Saved successfully.')->success()->seconds(30)->send();
        }
    }

    public function saveEmail($email)
    {
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Notification::make()->title('Invalid Email')->body('The provided email is either empty or not in a valid format.')->danger()->send();
            return;
        }

        $user = Auth::user();
        $user_data = $user->user_data;
        $toc_url = $user['sugam_url'];
        $user_id = $user->id;
        $username = $user_data['name'] ?? 'Unknown';
        $data = [
            'send_confirm_email' => true,
            'user_id' => $user_id,
            'email' => $email,
            'toc_url' => $toc_url,
            'username' => $username,
        ];
        $url = "https://sugamregister.tallycloud.in/api/";
        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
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
                Notification::make()->title('Error')->body('Failed to update the email. cURL Error: ' . $error)->danger()->send();
                return;
            }
            curl_close($ch);
            $decodedResponse = json_decode($response, true);
            if (isset($decodedResponse['message']) == 'success' && $decodedResponse['status'] === 200) {
                Notification::make()->title('Success')->body('An email has been sent to your inbox. Please click the verification link to continue saving this email.')->success()->seconds(30)->send();
            } else {
                Notification::make()->title('Error')->body('Failed to update the email. Response: ' . ($decodedResponse['message'] ?? 'Unknown error.'))->danger()->send();
            }
            return $decodedResponse;
        } catch (\Throwable $th) {
            Notification::make()->title('Error')->body('An unexpected error occurred while updating the email. Please try again.')->danger()->send();
        }
    }

    public function render()
    {
        return view('livewire.add-email-modal');
    }
}

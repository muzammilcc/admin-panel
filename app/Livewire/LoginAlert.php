<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\SugamTallyAPI;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class LoginAlert extends Component
{
    public $login_alert = 0;
    public $email;

    public function mount()
    {
        $this->login_alert = Auth::user()->login_alert;
        $this->email = Auth::user()->email;

        if (is_null($this->email) || $this->email === '') {
            $this->login_alert = 0;
        }
    }

    public function toggleloginAlert()
    {
        try {
            if ($this->login_alert == true) {
                if (is_null($this->email) || $this->email === '') {
                    Notification::make()->title(__("Configured email address."))->body('Please Add the E-mail address to get users login alerts in your inbox.')->info()->persistent()->send();
                    $this->dispatch('open-email-modal');
                }

                Notification::make()->title(__('Success'))->body('Login alert enabled')->success()->send();
            } else {
                SugamTallyAPI::loginAlert($this->login_alert, "");
                $this->dispatch('remove_email');
                User::where('id', Auth::user()->id)->update(['email' => null]);
                Notification::make()->title(__('Success'))->body('Login alert disabled')->success()->send();
            }

            $this->login_alert = $this->login_alert === true ? '1' : '0';
            User::where('id', Auth::user()->id)->update(['login_alert' => $this->login_alert]);
        } catch (\Exception $e) {
            Notification::make()->title(__('Error'))->body('Request Timeout occurred.')->danger()->send();
            return false;
        }
    }

    public function EditAlertEmail()
    {
        $this->dispatch('open-email-modal');
    }

    public function saveEmail()
    {
        try {

            $this->validate(['email' => 'required|email|max:255']);
            $response = SugamTallyAPI::loginAlert($this->login_alert, $this->email);

            if ($response) {
                User::where('id', Auth::user()->id)->update(['email' => $this->email]);
                Notification::make()->title(__('Success'))->body('Email address has been saved')->success()->send();
            } else {
                Notification::make()->title(__('Error'))->body('Contact To Support Team')->danger()->send();
            }

            $this->dispatch('close-email-modal');
        } catch (ValidationException $e) {
            Notification::make()->title(__('Error'))->body('Invalid email address. Please enter a valid email.')->danger()->send();
            $this->addError('email', 'Invalid email address. Please enter a valid email.');
        }
    }

    public function render()
    {
        return view('livewire.login-alert');
    }
}

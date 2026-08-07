<?php

namespace App\Listeners;

use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use Illuminate\Auth\Events\Authenticated;
use Illuminate\Support\Facades\Log;

class SendEmailConfigNotification
{

    public function handle(Authenticated $event): void
    {
        $user = $event->user;
        if (session()->has('email_forgot_pass_notification_shown')) {
            return;
        }
        if (empty($user->email_forgot_pass)) {
            $this->notifyAdminToConfigureEmail();
            session(['email_forgot_pass_notification_shown' => true]);
        }
    }


    protected function notifyAdminToConfigureEmail()
    {
        Notification::make()
            ->title('Important: Email Not Configured')
            ->body('Forgot password email is missing. Update it in your profile settings, accessible from the top-right menu or click this button.')
            ->danger()
            ->seconds(60)
            ->actions([
                Action::make('Update Email')
                    ->label('Update Email')
                    ->url('https://admin.tallycloud.in/admin/configuration?AddEmail=true')
                    // ->url('https://sugam.sangamcrm.com/admin/configuration?AddEmail=true')
                    // ->url('http://localhost:8000/admin/configuration?AddEmail=true'),
            ])
            ->icon('heroicon-o-exclamation-circle') // You can use a Filament icon here
            ->send();
    }
}

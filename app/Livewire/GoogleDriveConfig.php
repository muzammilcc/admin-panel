<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\BackupService;
use Filament\Actions\Action;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Livewire\Component;
use Filament\Forms\Set;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GoogleDriveConfig extends Component implements HasForms
{
    use InteractsWithForms;

    public $email;
    public $url_code;
    public $backup_time_1;
    public $backup_time_2;
    public $backup_time_3;

    protected $gdFolderPath;

    protected function getFormSchema(): array
    {
        return [
            Wizard::make()
                ->visible(!$this->checkGDFolder())
                ->steps([
                    // Step 1: Email address field
                    Step::make('Step 1: Enter Email')
                        ->icon('heroicon-o-envelope')
                        ->description('Enter a valid email to configure Google Drive.')
                        ->completedIcon('heroicon-o-envelope')
                        ->schema([
                            TextInput::make('email')->label('Google Drive Email')->required()->email()
                                ->placeholder('example@mail.com')
                                ->helperText('Click next button after adding email address.')
                                ->afterStateUpdated(function ($state, Set $set) {
                                    $user = Auth::user();
                                    Log::channel('google_drive')->info('Google Drive Configure request found for', [
                                        'user_name' => $user->name,
				    ]);
				    Notification::make()->title('Google Drive configuration is currently in progress and not functional at the moment.')->info()->send();
				    return;
                                    if ($user->email_gd !== $state || empty($user->email_gd)) {
                                        Notification::make()->title('Email updated successfully')->success()->send();
                                        // Log the email update action
                                        Log::channel('google_drive')->info('Google Drive email updated for user', [
                                            'user_id' => $user->id,
                                            'new_email' => $state,
                                        ]);

                                        //$redirectURL = "https://accounts.google.com/o/oauth2/auth?access_type=offline&client_id=1009261176382-kupvjr8j3oq6d1lttu4oqasj8vioo0dt.apps.googleusercontent.com&redirect_uri=http%3A%2F%2F127.0.0.1&response_type=code&scope=https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fdrive&state=2024-10-26+09%3A37%3A40.71133011+%2B0530+IST+m%3D%2B0.024002465368190737";
                                        $redirectURL = "https://accounts.google.com/o/oauth2/auth?access_type=offline&client_id=224460171710-4bj1bfjauntdsalo891qgsm2d4t6kf32.apps.googleusercontent.com&redirect_uri=http%3A%2F%2Flocalhost&response_type=code&scope=https%3A%2F%2Fwww.googleapis.com%2Fauth%2Fdrive&state=2024-11-27+16%3A56%3A08.242152095+%2B0530+IST+m%3D%2B0.0223200121133384914";
                                        if ($redirectURL) {
                                            User::where('id', Auth::user()->id)->update(['email_gd' => $state]);
                                            $set('url_step_enabled', true);
                                            session(['redirectURL' => $redirectURL]);
                                            redirect()->route('redirectURL');
                                        } else {
                                            Notification::make()->title('Email Verification Failed')->danger()->send();
                                            $set('url_step_enabled', false);
                                        }
                                    } else {
                                        if (!empty($user->email_gd)) {
                                            $set('url_step_enabled', true);
                                        }
                                    }
                                }),
                        ]),
                    // Step 2: URL & code block
                    Step::make('Step 2: Enter URL or Code')
                        ->icon('heroicon-o-link')
                        ->description('Provide the Google Drive authentication URL or code.')
                        ->completedIcon('heroicon-o-paper-clip')
                        ->schema([
                            TextInput::make('url_code')
                                ->label('URL or Authentication Code')
                                ->required()
                                ->placeholder('Enter URL or code')
                                ->helperText('This is required to authenticate your Google Drive.')
                                ->afterStateUpdated(function ($state, Set $set) {
                                    $verify_gd = BackupService::configureURLAddress($state);

                                    // Log the URL verification result
                                    Log::channel('google_drive')->info('Google Drive URL verification attempted', [
                                        'function_output' => $verify_gd,
                                    ]);

                                    if ($verify_gd) {
                                        Notification::make()->title('Google Drive Configured Successfully')->success()->send();
                                        Log::channel('google_drive')->info('Google Drive Configured Successfully');
                                        $set('url_step_enabled', true);
                                    } else {
                                        Notification::make()->title('URL Verification Failed')->danger()->send();
                                        Log::channel('google_drive')->error('Google Drive failed to Configure.');
                                        $set('url_step_enabled', false);
                                    }
                                }),
                        ]),
                ])->submitAction(Action::make('Submit')->action('ReloadPage')),

            Wizard::make()
                ->visible($this->checkGDFolder())
                ->steps([
                    // Step 3: Backup Schedular
                    Step::make('Add Scheduler')
                        ->icon('heroicon-o-clock')
                        // ->description('Set up the backup times for your Tally data.')
                        ->schema([
                            Fieldset::make('Backup Schedule')
                                ->label('Set Backup Times (Up to 3 Times Daily, 24-Hour Format):')
                                ->schema([
                                    TimePicker::make('backup_time_1')
                                        ->label('First Backup Time')
                                        ->required()
                                        ->seconds(false)
                                        ->placeholder('Select First Backup Time'),

                                    TimePicker::make('backup_time_2')
                                        ->label('Second Backup Time')
                                        ->seconds(false)
                                        ->placeholder('Select Second Backup Time'),

                                    TimePicker::make('backup_time_3')
                                        ->label('Third Backup Time')
                                        ->seconds(false)
                                        ->placeholder('Select Third Backup Time'),
                                ])
                                ->columns(3),
                        ]),
                ])->submitAction(Action::make('Submit')->action('addScheduleBackup')),


        ];
    }

    public function ReloadPage()
    {
        $this->dispatch('reload-page');
    }

    public function addScheduleBackup()
    {
        // Collect and filter the backup times (remove empty values)
        $backupTimes = [
            $this->backup_time_1,
            $this->backup_time_2,
            $this->backup_time_3,
        ];
        $backupTimes = array_filter($backupTimes); // Only keep non-empty times

        // Check if no backup times are selected
        if (empty($backupTimes)) {
            Notification::make()
                ->title('Backup Notification')
                ->body('Please select at least one backup time before submitting.')
                ->info()
                ->send();
            $this->ReloadPage();
            return; // Early return to prevent further validation
        }

        // Check if backup times are unique
        if (count($backupTimes) !== count(array_unique($backupTimes))) {
            Notification::make()
                ->title('Backup Times Error')
                ->body('Backup times must be unique.')
                ->danger()
                ->send();
            $this->ReloadPage();
            return; // Early return to stop further execution
        }

        User::where('id', Auth::user()->id)->update(['backup_schedule' => json_encode($backupTimes)]);
        BackupService::saveCronJobs($backupTimes);
        $this->ReloadPage();
    }

    public function ReconfigDrive($folderPath)
    {
        Log::channel('google_drive')->info('Reconfigure Google Drive Request found', ['folder_path' => $folderPath]);

        if (file_exists($folderPath)) {
            Log::channel('google_drive')->info("Deleting folder [$folderPath]");
            system("sudo -u enjay rm -rf " . escapeshellarg($folderPath));

            Notification::make()
                ->title('Email Removed')
                ->body('Your email has been successfully removed. Please reconfigure your email settings to continue saving backups to Google Drive.')
                ->info()
                ->seconds(30)
                ->send();
        }
        User::where('id', Auth::user()->id)->update(['email_gd' => null]);
        $this->ReloadPage();
    }

    protected function checkGDFolder(): bool
    {
        return file_exists($this->gdFolderPath);
    }


    public function mount()
    {
        $user_data = Auth::user(); // Get the authenticated user
        $adminName = $user_data->user_data['name'] ?? ''; // Use null coalescing operator to avoid errors

        $serverSelection = $user_data->user_data['toc_server_ip_c'] ?? ''; // Safely access the server IP

        $this->gdFolderPath = "/GDrive/{$serverSelection}/{$adminName}/.gd"; // Set GD folder path
        $this->email = $user_data->email_gd ?? ''; // Get the email or default to empty string

        // Use $user_data instead of undefined $user
        if ($user_data && isset($user_data->backup_schedule)) {
            $backupTimes = json_decode($user_data->backup_schedule, true);

            // Assign values to the properties
            $this->backup_time_1 = $backupTimes[0] ?? null; // First backup time
            $this->backup_time_2 = $backupTimes[1] ?? null; // Second backup time
            $this->backup_time_3 = $backupTimes[2] ?? null; // Third backup time
        }
    }


    public function render()
    {
        return view('livewire.google-drive-config');
    }
}

<div>
    <x-filament::button color="success" icon="heroicon-o-key" outlined wire:click="fetchUrl"
        wire:confirm="Are you sure you want to Activate Tally License?"
        tooltip="It will Activate Tally License for next 15 minutes">
        Activate Tally License
    </x-filament::button>

</div>

@push('scripts')
    @script
        <script>
            $wire.on('activate-tally', (url) => {
                if (url != "false") {
                    let popup = window.open(url);
                    if (popup === null || typeof popup === 'undefined') {
                        new FilamentNotification()
                            .title('Popups are blocked.')
                            .body('Please allow popups to reactivate your tally license and try again.')
                            .seconds(15)
                            .warning()
                            .send()
                    } else {
                        new FilamentNotification()
                            .title('Redirecting to Activate License')
                            .body('Please wait...')
                            .success()
                            .send()
                    }
                }
            });
        </script>
    @endscript
@endpush

<div>
    <x-filament::modal :close-by-clicking-away="true" alignment="center" width="md">
        <x-slot name="trigger">
            <x-filament::button outlined icon="heroicon-o-arrow-down-tray">
                Tally Upgrade/Downgrade
            </x-filament::button>
        </x-slot>

        <x-slot name="heading">
            Tally Installation
        </x-slot>
        <x-slot name="description">
            <div
                style="display: flex; flex-direction: column; justify-content: center;  height: 100%; margin-bottom: 30px;">
                <form wire:submit.prevent="tallyInstallation">
                    <table class="auto" style="width: 100%;margin-bottom:20px;margin-top:20px;">
                        <tbody>
                            <tr>
                                {{-- <td>
                                    <label for="mySelect" class="mr-2">Select Tally Version :</label>
                                </td> --}}
                                <td>
                                    <x-filament::input.wrapper>
                                        <x-filament::input.select wire:model="selectedOption" wire:click="fetchStatus" wire:confirm="Are you sure do you want to Install/Upgrade Tally?">
                                            @foreach ($options as $key => $value)
                                                <option value="{{ $key }}">{{ $value }}</option>
                                            @endforeach
                                        </x-filament::input.select>
                                    </x-filament::input.wrapper>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    {{-- <x-filament::button type="submit" wire:click="fetchStatus" outlined icon="heroicon-o-arrow-down-tray">Install New Tally
                        Version</x-filament::button> --}}
                </form>
                <div wire:loading style="padding-top: 10px;">
                    <span style="color: red;font-size: 15px;"> Installing new Tally Version. Please Wait... </span>
                </div>
                <br>
            </div>

        </x-slot>
    </x-filament::modal>
</div>


@push('scripts')
    @script
        <script>
            $wire.on('tally-installation', (tallyVersionStatus) => {
                if (tallyVersionStatus != "false") {
                    window.location.reload(tallyVersionStatus);
                }
            });
        </script>
    @endscript
@endpush



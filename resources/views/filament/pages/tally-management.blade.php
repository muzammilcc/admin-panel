<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Tally Upgrade/Downgrade
        </x-slot>
        <x-slot name="description">
            Select version from the dropdown to upgrade/downgrade your tally version.
        </x-slot>
        <table class="table-auto">
            <tbody>
                <tr>
                    <td style="margin-left: auto;margin-top:auto;">
                        <div class="">
                            {{-- @livewire('tally-installation') --}}
                            @livewire('tally-upgrade')
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        @if(!empty(optional(Auth::user())->user_data['toc_gateway_server_ip_c'] ?? null))
            <x-slot name="footerActions">
                <b>Reactivate your tally license from here:</b> 
                @livewire('activate-tally-license')
            </x-slot>
        @endif

    </x-filament::section>

</x-filament-panels::page>

<x-filament-panels::page>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">


    <!-- Google drive is removed permanantly. -->
    <x-filament::section icon="heroicon-m-cog" icon-color="primary" collapsible>
        <x-slot name="heading">
            Setting
        </x-slot>
        @livewire('ip-restriction')

        @livewire('biz-app')

        @livewire('cred-flow')

        @livewire('login-alert')

        @livewire('add-email-modal')
    </x-filament::section>

</x-filament-panels::page>

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
@endpush

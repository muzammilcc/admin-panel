@php
    $backupListDatas = App\Services\BackupService::getBackUpList($data);
@endphp
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
@endpush
<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Backup Restore
        </x-slot>
        <div class="overlay" wire:loading>
            <div class="loader"></div>
            <div class="loaderText">Listing your data backup...</div>
        </div>
        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 w-full inline-block align-middle">
                    <div class="overflow-hidden">
                        <table class="w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead>
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xl font-sans text-black font-semibold uppercase dark:text-neutral-500">
                                        Name</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-start text-xl font-sans text-black font-semibold uppercase dark:text-neutral-500">
                                        Date Time</th>
                                    <th scope="col"
                                        class="px-6 py-3 text-end text-xl font-sans text-black font-semibold uppercase dark:text-neutral-500">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">
                                @forelse ($backupListDatas as $restoreData)
                                    @livewire('restore', ['record' => $restoreData])
                                @empty
                                    <p>No backup list data available, Please retry again.</p>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-8">
                            {{ $backupListDatas->links('pagination::simple-tailwind') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>

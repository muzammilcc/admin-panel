@php
    $user = Auth::user();
    $userData = $user->user_data;
@endphp

<x-filament-widgets::widget>
    <x-filament::section icon="heroicon-m-user" icon-color="primary">

        <x-slot name="heading">
            Account details
        </x-slot>

        <div class="grid-cols-1 flex  mt-5">
            <table class="table-auto w-full">
                <tbody>
                    <tr>
                        <td style="width:200px">
                            <div class="flex flex-row gap-4 py-4">
                                <x-filament::icon icon="heroicon-o-building-office" class="h-6 w-6" />
                                <h4 class="text-2xl text-sm font-medium text-gray-500 dark:text-gray-400">
                                    Account
                                </h4>
                            </div>
                        </td>
                        <td style="width:200px">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span
                                    class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">{{ $userData['account_name'] ?? '' }}</span>
                            </p>
                        </td>
                        <td style="">
                            <div class="flex flex-row gap-4 py-4">
                                <x-filament::icon icon="heroicon-o-calendar-days" class="h-6 w-6" />
                                <h4 class="text-2xl text-sm font-medium text-gray-500 dark:text-gray-400">
                                    Subscription From
                                </h4>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span
                                    class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">{{ (!empty($userData['start_date']) && !empty($userData['end_date'])) ? (date_format(date_create($userData['start_date']), 'M j, Y') . ' To ' . date_format(date_create($userData['end_date']), 'M j, Y')) : 'N/A' }}</span>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:200px">
                            <div class="flex flex-row gap-4 py-4">
                                <x-filament::icon icon="heroicon-o-users" class="h-6 w-6" />
                                <h4 class="text-2xl text-sm font-medium text-gray-500 dark:text-gray-400">
                                    Partner
                                </h4>
                            </div>
                        </td>
                        <td style="width:200px">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span
                                    class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">{{ $userData['member_of_name'] ?? 'Enjay It Solution' }}</span>
                            </p>
                        </td>
                        <td style="">
                            <div class="flex flex-row gap-4 py-4">
                                <x-filament::icon icon="heroicon-o-user" class="h-6 w-6" />
                                <div class="text-center">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Users Plan
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span
                                    class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">{{ $userData['active_users'] ?? 'N/A' }}</span>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="width:200px">
                            <div class="flex flex-row gap-4 py-4">
                                <x-filament::icon icon="heroicon-o-information-circle" class="h-6 w-6" />
                                <h4 class="text-2xl text-sm font-medium text-gray-500 dark:text-gray-400">
                                    Tally Version
                                </h4>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                <span class="text-md font-semibold tracking-tight text-gray-950 dark:text-white"
                                    style=" background-color: white; font-weight: 600; padding: 3px 6px; border: 1px solid transparent; min-width: 10px; vertical-align: middle; border-radius: 99999px; border-color: rgba(241,85,30,255); color: rgba(241,85,30,255);font-size: 13px;">{{ $userData['tally_version'] ?? '' }}</span>
                            </p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-slot name="footerActions">
            @livewire('export-configuration')
        </x-slot>
    </x-filament::section>
</x-filament-widgets::widget>

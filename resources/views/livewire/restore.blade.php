<tr class="hover:bg-gray-100 dark:hover:bg-neutral-700">
    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200">
        {{ $record['name'] ?? '' }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
        {{ date_format(date_create($record['snapshot_datetime']), 'j M Y h:i:s A') ?? '' }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
        <x-filament::button wire:click="updateBackup" size="sm" icon="heroicon-o-circle-stack" outlined>
            <span wire:loading.remove wire.target="updateBackup">Restore</span>
            <span wire:loading wire.target="updateBackup">Restoring Data...</span>
            <div class="overlay" wire:loading>
                <div class="loader"></div>
                <div class="loaderText">Restoring your data backup...</div>
            </div>
        </x-filament::button>
    </td>
</tr>

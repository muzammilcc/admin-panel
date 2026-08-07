<div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <div class="flex items-center">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
            <span class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">
                Biz Analyst
            </span>
        </p> &nbsp;
        <x-filament::icon-button icon="heroicon-o-question-mark-circle"
            tooltip="Install/Uninstall Biz App on Cloud server."
            label="Biz App" />
    </div>
    <div class="overlay" wire:loading wire:target="togglebizApp">
        <div class="loader"></div>
        <div class="loaderText" style="left: 40%">Performing action please wait...</div>
    </div>
    <div class="flex items-center" wire:change="togglebizApp" wire:confirm="Do you really want to change?">
        <input type="checkbox" id="togglebizApp" class="toggle-checkbox hidden" @if ($biz_app == 1) checked @endif wire:model="biz_app">
        <label for="togglebizApp" style="width: 3.5rem;"
            class="toggle-label cursor-pointer h-8 flex items-center bg-gray-300 rounded-full p-1 duration-300 ease-in-out">
            <div class="toggle-dot bg-white w-6 h-6 rounded-full shadow-md transform duration-300 ease-in-out">
            </div>
        </label>
    </div>
</div>

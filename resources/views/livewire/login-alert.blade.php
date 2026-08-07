<div class="flex items-center justify-between p-4 bg-white dark:bg-gray-800 rounded-lg shadow-md">
    <!-- Alert Header with Tooltip -->
    <style>
        .beta-card {
            background: linear-gradient(270deg, #ff3100, #feb47b, #f3c8bd);
            background-size: 600% 600%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 3s ease infinite;
            font-style: italic;
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 0%;
            }

            100% {
                background-position: 0% 50%;
            }
        }
    </style>
    <div class="flex items-center">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
            <span class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">
                Login Alert
            </span>
        </p>
        &nbsp;
        <p class="beta-card">Beta</p>&nbsp;
        <x-filament::icon-button icon="heroicon-o-question-mark-circle"
            tooltip="Enable this feature to get your users login alert at your mail box. Currently this is in beta version."
            label="Login Alert" />
    </div>

    <!-- Loading Overlay -->
    <div class="overlay" wire:loading>
        <div class="loader"></div>
        <div class="loaderText" style="left: 40%">Performing action, please wait...</div>
    </div>

    @if (!empty($email))
        <div class="flex items-center space-x-2">
            <b class="mr-1">E-mail:</b>&nbsp;
            <p>{{ $email }}</p>&nbsp;
            <x-filament::icon-button icon="heroicon-s-pencil-square" tooltip="Edit E-mail Address."
                label="Change E-mail" wire:click="EditAlertEmail" />
        </div>
    @endif

    <div class="flex items-center" wire:change="toggleloginAlert" wire:confirm="Do you really want to change?">
        <input type="checkbox" id="toggleloginAlert" class="toggle-checkbox hidden"
            @if ($login_alert == 1) checked @endif wire:model="login_alert">
        <label for="toggleloginAlert" style="width: 3.5rem;"
            class="toggle-label cursor-pointer h-8 flex items-center bg-gray-300 rounded-full p-1 duration-300 ease-in-out">
            <div class="toggle-dot bg-white w-6 h-6 rounded-full shadow-md transform duration-300 ease-in-out">
            </div>
        </label>
    </div>

    <!-- Modal for Configuring Email -->
    <div x-data="{ open: false }" @open-email-modal.window="open = true; $nextTick(() => $refs.email.focus())"
        @close-email-modal.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center min-h-screen bg-black bg-opacity-50 transition-opacity duration-300 ease-out"
        @keydown.enter.window="if (open) $refs.saveButton.click()" x-show="open"
        x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-300"
        x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">

        <div class="bg-gray-200 dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md mx-auto p-6 relative">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                Configure Email Address
            </h3>
            <div class="mt-4">
                <input type="email" id="email" x-ref="email" wire:model.defer="email"
                    placeholder="i.e: abc@gmail.com"
                    class="w-full mt-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-lg focus:outline-none focus:ring-2 focus:ring-coral-500 focus:border-coral-500 dark:bg-gray-800 dark:text-gray-300">
                @error('email')
                    <span class="text-red-500 text-sm mt-2">{{ $message }}</span>
                @enderror
            </div>
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" @click="open = false"
                    class="inline-flex items-center px-4 py-2 bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold rounded-md shadow-lg hover:bg-gray-400 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:focus:ring-gray-500">
                    Cancel
                </button>&nbsp;&nbsp;
                <button type="button" wire:click="saveEmail" x-ref="saveButton"
                    class="inline-flex items-center px-4 py-2 bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold rounded-md shadow-lg hover:bg-gray-400 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:focus:ring-gray-500">
                    Save
                </button>
            </div>
        </div>
    </div>


</div>

@push('scripts')
    @script
        <script>
            $wire.on('remove_email', () => {
                window.location.reload(true);
            });
        </script>
    @endscript
@endpush

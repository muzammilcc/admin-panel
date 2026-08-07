<div>
    <style>
        .toggle-checkbox:checked+.toggle-label {
            background-color: coral;
        }

        .toggle-checkbox:checked+.toggle-label .toggle-dot {
            transform: translateX(1.5rem);
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .loader {
            border: 16px solid #f3f3f3;
            border-top: 16px solid coral;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            animation: spin 2s ease-in-out infinite;
            position: fixed;
            top: 45%;
            left: 45%;
            transform: translate(-50%, -50%);
        }

        .loaderText {
            top: 65%;
            left: 42%;
            color: white;
            position: fixed
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes gradientShift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .beta-card {
            background: linear-gradient(270deg, #ff3100, #feb47b, #f3c8bd);
            background-size: 600% 600%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientShift 2s ease infinite;
        }
    </style>
    <div class="overlay" wire:loading>
        <div class="loader"></div>
        <div class="loaderText">Changing path please wait...</div>
    </div>

    <div class="flex items-center" wire:change="toggleExportType"
        wire:confirm="This setting will only be used when you log in through the Web! Do you really want to change?">
        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
            <span class="text-md font-semibold tracking-tight text-gray-950 dark:text-white">
                One click export:
            </span>
        </p>
        &nbsp;<input type="checkbox" id="toggle" @if ($exportType === 'local') checked @endif
            class="toggle-checkbox hidden" wire:model="exportType">
        <label for="toggle" style="width: 3.5rem;"
            title="Configure your Export Setting to download either on your computer or cloud path."
            class="toggle-label cursor-pointer h-8 flex items-center bg-gray-300 rounded-full p-1 duration-300 ease-in-out">
            <div class="toggle-dot bg-white w-6 h-6 rounded-full shadow-md transform duration-300 ease-in-out"></div>
        </label>&nbsp;
        <div title="This is beta version may cause error while downloading large data."
            style="display: flex; align-items: center; cursor: pointer;">
            <p class="beta-card">Beta</p>&nbsp;
        </div>

    </div>
    @if ($exportType === 'local')
        <p class="mt-2 text-sm font-medium text-gray-500 dark:text-gray-400">Export in local is Enabled.
            The Export data will be directly downloaded to your local system.</p>
    @else
        <p class="mt-2 text-sm font-medium text-gray-500 dark:text-gray-400">Export in local is disabled.
            Enable it to get the Export data directly on your local system.</p>
    @endif
</div>

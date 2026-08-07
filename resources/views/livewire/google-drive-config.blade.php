<div>
    <style>
        .tooltip-container {
            position: relative;
            display: inline-block;
            cursor: pointer;
        }

        .tooltip-text {
            visibility: hidden;
            width: 150px;
            background-color: #333;
            color: #fff;
            text-align: center;
            border-radius: 4px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            /* Position above the icon */
            left: 50%;
            margin-left: -75px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 12px;
        }

        .tooltip-container:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        .tooltip-icon {
            margin-left: 8px;
        }
    </style>
    <form wire:submit.prevent="submit">
        {{ $this->form }}
    </form>

    <button id="hideBtn" hidden wire:click="ReconfigDrive('{{ $this->gdFolderPath }}')"
        wire:confirm="Your current email address will be removed, Are you sure do you want to change email address?">Reconfigure
        Google Drive</button>

    @if ($this->email)
        <x-slot name="headerEnd">
            <div style="display: flex; align-items: center;">
                Email:&nbsp; <strong>{{ $this->email }}</strong>
                <div class="tooltip-container" id="reconfigureGd">
                    <i class="fa-trash fa-solid fa-recycle mr-2 tooltip-icon" style="color: #FF7855;"></i>
                    <span class="tooltip-text">Remove & Reconfigure Email Address</span>
                </div>
            </div>
        </x-slot>

        {{-- <x-slot name="footerActions">
            <div class="p-6 bg-white rounded shadow-md">
                <h2 class="text-lg font-semibold mb-4">Google Drive Storage Information</h2>

                <!-- Account Info -->
                <p><strong>Account Name:</strong> {{ $account_name }}</p>
                <!-- Storage Usage -->
                <div class="my-4">
                    <p><strong>Total Storage:</strong> {{ number_format($total_bytes / 1024 ** 3, 2) }} GB</p>
                    <p><strong>Used Storage:</strong> {{ number_format($bytes_used / 1024 ** 3, 2) }} GB</p>
                    <p><strong>Free Storage:</strong> {{ number_format($bytes_free / 1024 ** 3, 2) }} GB</p>
                    <p><strong>In Trash:</strong> {{ number_format($bytes_in_trash / 1024 ** 3, 2) }} GB</p>

                    <!-- Storage Bar -->
                    <div class="w-full bg-gray-200 rounded h-4 mt-2 overflow-hidden">
                        <div class="bg-blue-600 h-full" style="width: {{ ($bytes_used / $total_bytes) * 100 }}%;"></div>
                    </div>
                    <p class="text-sm mt-1 text-gray-500">Storage Used:
                        {{ number_format(($bytes_used / $total_bytes) * 100, 2) }}%</p>
                </div>

                <!-- Footer Actions (Placeholder) -->
                <x-slot name="footerActions">
                    <button class="mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Refresh
                        Data</button>
                </x-slot>
            </div>


        </x-slot> --}}
    @endif

    <script>
        document.addEventListener('reload-page', function() {
            window.location.reload();
        });

        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('reconfigureGd');
            btn.addEventListener('click', function() {
                const btn2 = document.getElementById('hideBtn');
                btn2.click();
            });
        });
    </script>

</div>

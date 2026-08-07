<div>
    <style>
        /* Background for modal */
        #emailModal {
            transition: opacity 0.2s ease, visibility 0.2s ease;
            background-color: rgb(0 0 0 / 6%);
            /* Faster transition */
        }

        /* Coral color for modal */
        .bg-coral-500 {
            background-color: #FF7F50;
        }

        .bg-coral-600 {
            background-color: #FF6347;
        }

        /* Hover effects for buttons */
        .bg-coral-500:hover {
            background-color: #FF6347;
        }

        .bg-gray-300:hover {
            background-color: #E2E8F0;
        }

        /* Focus ring effect for input */
        .focus:ring-blue-400 {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
        }

        /* Modal appearance and fade-in effect */
        .hidden {
            visibility: hidden;
            opacity: 0;
        }

        .hidden.show {
            visibility: visible;
            opacity: 1;
        }

        /* Modal container */
        #emailModal .bg-gray-100 {
            background-color: #fff;
        }

        /* Increased modal width */
        .max-w-lg {
            max-width: 32rem;
            /* Larger modal width */
        }

        /* Increased padding and spacing */
        .p-8 {
            padding: 2rem;
        }

        .mt-6 {
            margin-top: 1.5rem;
        }

        .mb-6 {
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="overlay" wire:loading>
        <div class="loader"></div>
        <div class="loaderText">Verifying email please wait...</div>
    </div>

    <!-- Modal -->
    <div id="emailModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
        <div class="bg-gray-100 rounded-lg p-8 max-w-lg w-full"> <!-- Increased padding and width -->
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-semibold text-gray-800">Configure Email Address</h3>
                <!-- Increased title size -->
                {{-- <button id="closeModalButton" class="text-gray-500 hover:text-gray-700">&times;</button> --}}
            </div>
            <form id="emailConfigForm" class="mt-6">
                <div class="mb-6">
                    <input type="email" id="emailAddress"
                        class="mt-1 p-3 w-full border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="Enter email address" required value="{{ $this->email }}">
                </div>
            </form>
            <div class="mt-6 flex justify-end space-x-4">
                <button id="closeModalButton"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded">Close</button>&nbsp;&nbsp;
                <!-- Increased button padding -->
                <button id="saveEmailBtn"
                    class="bg-coral-500 hover:bg-coral-600 text-white px-6 py-3 rounded">Verify</button>
                <!-- Increased button padding -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @script
        <script>
            const url = new URL(window.location.href);
            url.search = '';
            window.history.replaceState({}, document.title, url.href);

            // Show modal when Livewire event is triggered
            $wire.on('send_confirm_email_modal', () => {
                var modal = document.getElementById('emailModal');
                var emailInput = document.getElementById('emailAddress');
                modal.classList.remove('hidden');
                emailInput.focus();
            });

            // Save email logic
            document.getElementById('saveEmailBtn').addEventListener('click', function() {
                saveEmail();
            });

            // Close modal when the close button is clicked
            document.getElementById('closeModalButton').addEventListener('click', function() {
                closeModal();
            });

            // Handle Enter key press in the input field
            document.getElementById('emailAddress').addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault(); // Prevent form submission or other default actions
                    saveEmail(); // Trigger the save logic
                }
            });

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    var modal = document.getElementById('emailModal');
                    // Ensure the modal is visible (not hidden) before proceeding
                    if (!modal.classList.contains('hidden')) {
                        event.preventDefault(); // Prevent default behavior
                        closeModal();
                    }
                }
            });


            // Close modal function
            function closeModal() {
                var modal = document.getElementById('emailModal');
                modal.classList.add('hidden');
            }

            // Save email function
            function saveEmail() {
                var emailAddress = document.getElementById('emailAddress').value;
                if (emailAddress) {
                    @this.call('saveEmail', emailAddress);
                    var modal = document.getElementById('emailModal');
                    modal.classList.add('hidden');
                }
            }
        </script>
    @endscript
@endpush

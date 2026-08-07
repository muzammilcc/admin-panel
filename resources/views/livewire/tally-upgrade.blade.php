<div>
    <form wire:change="updateTallyVersion" wire:confirm="Are you sure do you want to upgrade/downgrade tally?">
        {{ $this->form }}
    </form>

    <div x-data="{  openModal: false,  list: [],  filteredList: [], selected: [], search: '',
            toggle(item) {
                if (this.selected.includes(item)) {
                    this.selected = this.selected.filter(i => i !== item);
                } else {
                    this.selected.push(item);
                }
            },

            getName(path) {
                return path.replace(/\\/g, '/').split('/').pop();
            }
        }" @open-tally-modal.window=" openModal = true;  list = $event.detail; filteredList = list; selected = []; search = '';">

        <!-- Modal Overlay -->
        <div x-show="openModal" x-transition.opacity style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

            <!-- Modal Box (Large) -->
            <div x-transition.scale class="bg-white rounded-xl shadow-2xl w-[70vw] max-w-5xl p-6 border border-gray-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-3 text-center">Select Tally Versions to Install</h2>

                <p class="text-gray-600 text-center mb-6">Multiple Tally installations detected. Choose one or more versions to install or upgrade.</p>

                <!-- Table List -->
                <div class="border rounded-lg bg-gray-50 max-h-[50vh] overflow-y-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-200 text-gray-700 text-sm uppercase">
                            <tr>
                                <th class="p-3 w-10"></th>
                                <th class="p-3">Tally Folder Path</th>
                            </tr>
                        </thead>

                        <tbody>
                            <template x-for="item in filteredList" :key="item">
                                <tr @click="toggle(item)" class="cursor-pointer border-b hover:bg-blue-100 transition" :class="selected.includes(item) ? 'bg-blue-200 font-medium' : ''">
                                    <td class="p-3">
                                        <input type="checkbox" :checked="selected.includes(item)" @click.stop="toggle(item)">
                                    </td>
                                    <td class="p-3">
                                        <span x-text="getName(item)"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Buttons -->
                <div class="flex justify-between mt-6 bg-gray-100 p-4 rounded-lg border-t border-gray-300">
                    <button @click="openModal=false" class="px-5 py-2 bg-gray-200 text-gray-700 font-semibold rounded-md hover:bg-gray-800 transition">Cancel</button>
                    <button :disabled="selected.length === 0" class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-md disabled:bg-green-300 hover:bg-green-700 transition" @click="$wire.call('installSelectedTallyFromJS', selected); openModal = false;">Install Selected ( <span x-text="selected.length"></span> )</button>
                </div>

            </div>
        </div>
    </div>

    <div class="overlay" wire:loading>
        <div class="loader"></div>
        <div class="loaderText">Installing Version please wait...</div>
    </div>
</div>

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
@endpush

@push('scripts')
    @script
        <script>          
            Livewire.on('showSelectTallyModal', (data) => {
                const paths = data[0].tally_list.tally_list;
                window.dispatchEvent(new CustomEvent('open-tally-modal', {
                    detail: paths
                }));
            });
        </script>
    @endscript
@endpush

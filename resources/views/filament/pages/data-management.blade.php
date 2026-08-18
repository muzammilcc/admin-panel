<x-filament-panels::page>
    <div x-data="{
        selected: null,
        showCtx: false,
        ctxX: 0,
        ctxY: 0,
        
        showModal: false,
        modalType: 'folder',
        modalInput: '',
        uploadingFile: '',
        isUploading: false,
        uploadProgress: 0,

        handleUpload(e) {
            if(e.target.files.length > 0) {
                this.uploadingFile = e.target.files[0].name;
                this.isUploading = true;
                this.uploadProgress = 0;
            }
        },

        openModal(type) {
            this.modalType = type;
            this.modalInput = '';
            this.showModal = true;
            setTimeout(() => this.$refs.modalInput.focus(), 50);
        },
        submitModal() {
            if(this.modalInput.trim()) {
                $wire.createItem(this.modalType, this.modalInput);
            }
            this.showModal = false;
        },

        openCtx(e, item) {
            this.selected = item;
            this.ctxX = e.clientX;
            this.ctxY = e.clientY;
            this.showCtx = true;
        },
        closeCtx() {
            this.showCtx = false;
        }
    }" @click.window="closeCtx(); selected = null;" @dm-upload-complete.window="isUploading = false; $refs.fileUploader.value = ''">
        <!-- FontAwesome: inside component so Livewire SPA removes it on navigation -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


        <!-- File Explorer Card -->
        <x-filament::section>
            <x-slot name="heading">
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="fa-regular fa-folder-open" style="color:#f1551e;"></i>
                    <span>File Explorer</span>
                </div>
            </x-slot>

            <x-slot name="headerEnd">
                <div style="display:flex;gap:8px;">
                    <button class="dm-btn-primary" @click="openModal('folder')">
                        <i class="fa-solid fa-folder-plus" style="font-size: 12px;"></i> New Folder
                    </button>
                    <button class="dm-btn-primary" @click="openModal('file')">
                        <i class="fa-solid fa-file-circle-plus" style="font-size: 12px;"></i> New File
                    </button>
                    
                    <input type="file" x-ref="fileUploader" id="fileUploader" wire:model="uploadFile" style="display: none;" @change="handleUpload" x-on:livewire-upload-progress="uploadProgress = $event.detail.progress">
                    
                    <button class="dm-btn-primary" onclick="document.getElementById('fileUploader').click()">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size: 12px;" wire:loading.remove wire:target="uploadFile"></i>
                        <i class="fa-solid fa-spinner fa-spin" style="font-size: 12px;" wire:loading wire:target="uploadFile"></i>
                        <span wire:loading.remove wire:target="uploadFile">Upload</span>
                        <span wire:loading wire:target="uploadFile">Uploading...</span>
                    </button>
                </div>
            </x-slot>

            <!-- Address / Breadcrumb Bar -->
            <div class="dm-address-bar">
                <button class="dm-address-btn" wire:click="navigateUp" title="Go Up">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <button class="dm-address-btn" wire:click="loadDirectory" title="Refresh">
                    <i class="fa-solid fa-rotate-right"></i>
                </button>
                <div class="dm-search-wrap">
                    <i class="fa-solid fa-magnifying-glass dm-search-icon"></i>
                    <input type="text" wire:model.live.debounce.300ms="searchQuery" class="dm-search-input" placeholder="Search in folder...">
                </div>
            </div>

            <!-- Folder Grid -->
            <div id="folderGrid" class="dm-folder-grid" wire:poll.2s="loadDirectory">
                @foreach($files as $item)
                    <div class="dm-folder-item" 
                         :class="{ 'selected': selected === '{{ $item['name'] }}' }"
                         @click.stop="selected = '{{ $item['name'] }}'"
                         wire:dblclick="openFolder('{{ $item['name'] }}')"
                         @contextmenu.prevent.stop="openCtx($event, '{{ $item['name'] }}')">
                        
                        @if($item['type'] === 'folder')
                            <svg viewBox="0 0 100 100" width="46" height="46">
                                <path d="M12,24 C12,20 15,17 19,17 L38,17 C41,17 44,19 46,22 L51,28 L81,28 C85,28 88,31 88,35 L88,74 C88,78 85,81 81,81 L19,81 C15,81 12,78 12,74 Z" fill="#ca8a04"/>
                                <rect x="27" y="11" width="36" height="40" rx="2" fill="#ffffff" stroke="#d1d5db" stroke-width="1.5"/>
                                <line x1="34" y1="20" x2="56" y2="20" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                                <line x1="34" y1="26" x2="50" y2="26" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                                <line x1="34" y1="32" x2="53" y2="32" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M10,34 C10,30 13,27 17,27 L83,27 C87,27 90,30 90,34 L90,75 C90,79 87,82 83,82 L17,82 C13,82 10,79 10,75 Z" fill="#fbbf24"/>
                            </svg>
                        @else
                            @php
                                $icons = [
                                    'zip' => ['icon' => 'fa-file-zipper', 'color' => '#7c3aed'],
                                    'tsf' => ['icon' => 'fa-database', 'color' => '#2563eb'],
                                    'log' => ['icon' => 'fa-file-lines', 'color' => '#6b7280'],
                                    'tmp' => ['icon' => 'fa-file-circle-exclamation', 'color' => '#dc2626'],
                                ];
                                $f = $icons[$item['ext']] ?? ['icon' => 'fa-file', 'color' => '#6b7280'];
                            @endphp
                            <div style="width:46px;height:46px;display:flex;align-items:center;justify-content:center;font-size:24px;color:{{ $f['color'] }};">
                                <i class="fa-solid {{ $f['icon'] }}"></i>
                            </div>
                        @endif
                        <span class="dm-label">{{ $item['name'] }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Footer / Status Bar -->
            <div class="dm-card-footer">
                <span id="itemCount">{{ count($files) }} item{{ count($files) !== 1 ? 's' : '' }}</span>
                <span id="selectedLabel" style="color:#f1551e; font-weight:500;" x-text="selected ? '&quot;' + selected + '&quot; selected' : ''"></span>
            </div>
        </x-filament::section>

        <!-- Context Menu -->
        <div class="dm-context-menu" :class="{ 'show': showCtx }" :style="`left: ${ctxX}px; top: ${ctxY}px;`" @click.stop>
            <div class="dm-ctx-item" @click="if(selected) { $wire.openFolder(selected); closeCtx(); }">
                <span class="dm-ctx-icon"><i class="fa-regular fa-folder-open" style="color:#f1551e;"></i></span> Open
            </div>
            <div class="dm-ctx-item" @click="if(selected) { $wire.downloadItem(selected); closeCtx(); }">
                <span class="dm-ctx-icon"><i class="fa-solid fa-download" style="color:#3b82f6;"></i></span> Download
            </div>
            <div class="dm-ctx-sep"></div>
            <div class="dm-ctx-item" @click="if(selected) { $wire.deleteItem(selected); closeCtx(); }">
                <span class="dm-ctx-icon"><i class="fa-regular fa-trash-can" style="color:#ef4444;"></i></span> Delete
            </div>
        </div>

        <!-- Uploading Modal -->
        <div class="dm-modal-overlay" style="display: none;" x-show="isUploading" @click.stop>
            <div class="dm-modal" style="text-align: center; width: 280px;" @click.stop>
                <i class="fa-solid fa-cloud-arrow-up fa-bounce" style="font-size: 36px; color: var(--dm-primary); margin-bottom: 16px;"></i>
                <div class="dm-modal-title">Uploading File</div>
                <div style="font-size: 14px; font-weight: 500; color: #111827; margin-bottom: 12px; word-break: break-all;" x-text="uploadingFile"></div>
                
                <div style="width: 100%; height: 6px; background-color: #e5e7eb; border-radius: 9999px; margin-bottom: 8px; overflow: hidden;">
                    <div style="height: 100%; background-color: var(--dm-primary); transition: width 0.2s ease;" :style="'width: ' + uploadProgress + '%'"></div>
                </div>
                
                <div style="font-size: 13px; color: #6b7280;" x-text="uploadProgress < 100 ? 'Uploading: ' + uploadProgress + '%' : 'Processing file on server...'"></div>
            </div>
        </div>

        <!-- Create Modal -->
        <div class="dm-modal-overlay" x-show="showModal" style="display: none;" @click.stop>
            <div class="dm-modal" @click.stop>
                <div class="dm-modal-title" x-text="modalType === 'folder' ? 'Create New Folder' : 'Create New File'"></div>
                <input type="text" class="dm-modal-input" x-ref="modalInput" x-model="modalInput" @keydown.enter="submitModal()" @keydown.escape="showModal = false" placeholder="Enter name...">
                <div class="dm-modal-actions">
                    <button class="dm-btn-secondary" @click="showModal = false">Cancel</button>
                    <button class="dm-btn-primary" @click="submitModal()">Create</button>
                </div>
            </div>
        </div>

        <!-- Toast Notification -->
        <div id="toast" class="dm-toast">
            <div class="dm-toast-icon success" id="toastIcon">
                <i class="fa-solid fa-check"></i>
            </div>
            <div class="dm-toast-body">
                <div class="dm-toast-title" id="toastTitle">Success</div>
                <div class="dm-toast-msg" id="toastMsg">Operation completed.</div>
            </div>
        </div>

    </div>
</x-filament-panels::page>

@push('styles')
<style>
    /* ─── Data Management CSS Variables ─── */
    :root {
        --dm-primary: rgb(241, 85, 30);
        --dm-primary-hover: rgb(220, 72, 18);
    }


    .dm-client-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 20px;
    }

    /* ─── Client Bar ─── */
    .dm-client-bar {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .dm-client-label {
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
        white-space: nowrap;
    }
    /* ─── Select Wrapper (single custom chevron, no native arrow) ─── */
    .dm-select-wrap {
        position: relative;
        display: inline-flex;
        align-items: center;
    }
    .dm-client-select {
        border: 1px solid #d1d5db;
        background: #ffffff;
        border-radius: 8px;
        padding: 7px 36px 7px 12px;
        font-size: 13px;
        color: #111827;
        outline: none;
        cursor: pointer;
        min-width: 280px;
        max-width: 100%;
        -webkit-appearance: none;
        appearance: none;
        background-image: none !important;
    }
    .dm-client-select:focus {
        border-color: var(--dm-primary);
        box-shadow: 0 0 0 2px rgba(241, 85, 30, 0.15);
    }
    .dm-select-arrow {
        position: absolute;
        right: 10px;
        pointer-events: none;
        color: #6b7280;
        font-size: 11px;
    }
    .dm-server-status {
        font-size: 12px;
        color: #6b7280;
        margin-left: auto;
    }

    /* ─── Address / Breadcrumb Bar ─── */
    .dm-address-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 0 0 10px 0;
        border-bottom: 1px solid #f3f4f6;
        background-color: #ffffff;
        margin: 0 -20px;
        padding-left: 20px;
        padding-right: 20px;
        margin-bottom: 0;
        position: sticky;
        top: 4rem;        /* sits flush below the 64px sticky topbar */
        z-index: 10;      /* below topbar z-20, above grid content */
    }
    .dm-address-btn {
        width: 28px;
        height: 28px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: #6b7280;
        font-size: 11px;
        transition: background 0.1s;
        flex-shrink: 0;
    }
    .dm-address-btn:hover {
        background: #f3f4f6;
        color: #111827;
    }
    .dm-address-path {
        flex: 1;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: white;
        padding: 5px 12px;
        font-size: 12px;
        color: #374151;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        min-width: 0;
        overflow: hidden;
    }
    .dm-address-path #breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        overflow: hidden;
        white-space: nowrap;
        min-width: 0;
        flex: 1;
    }
    .dm-address-path .dm-crumb { color: #374151; white-space: nowrap; flex-shrink: 0; }
    .dm-address-path .dm-crumb-sep { color: #9ca3af; font-size: 10px; margin: 0 4px; flex-shrink: 0; }
    .dm-address-path .dm-crumb.active { color: #111827; font-weight: 600; white-space: nowrap; }

    /* ─── Search ─── */
    .dm-search-wrap {
        position: relative;
        flex: 1;
    }
    .dm-search-input {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 14px 8px 34px;
        font-size: 13px;
        color: #374151;
        background: white;
        outline: none;
        width: 100%;
    }
    .dm-search-input:focus { border-color: var(--dm-primary); }
    .dm-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 13px;
    }

    /* ─── Folder Grid ─── */
    .dm-folder-grid {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        gap: 4px;
        padding: 16px 0;
        min-height: 160px;
    }
    .dm-folder-item {
        width: 90px;
        padding: 8px 6px;
        border-radius: 8px;
        border: 1px solid transparent;
        cursor: pointer;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        align-self: flex-start;
        gap: 5px;
        transition: all 0.12s ease;
        user-select: none;
        box-sizing: border-box;
    }
    .dm-folder-item:hover {
        background-color: #f3f4f6;
        border-color: #e5e7eb;
    }
    .dm-folder-item.selected {
        background-color: rgba(241, 85, 30, 0.08);
        border-color: var(--dm-primary);
    }
    .dm-folder-item .dm-label {
        font-size: 11px;
        font-weight: 400;
        color: #111827;
        text-align: center;
        line-height: 1.3;
        max-width: 100%;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        width: 78px;
    }

    /* ─── Card Footer ─── */
    .dm-card-footer {
        padding: 10px 0 0 0;
        border-top: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        color: #6b7280;
    }

    /* ─── Primary Button ─── */
    .dm-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: var(--dm-primary);
        color: white;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background 0.1s;
    }
    .dm-btn-primary:hover { background-color: var(--dm-primary-hover); }

    /* ─── Context Menu ─── */
    .dm-context-menu {
        position: fixed;
        z-index: 9000;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        width: 160px;
        padding: 4px;
        display: none;
    }
    .dm-context-menu.show { display: block; }
    .dm-ctx-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
        font-weight: 500;
    }
    .dm-ctx-item:hover { background-color: #f3f4f6; color: #111827; }
    .dm-ctx-icon { font-size: 12px; width: 14px; text-align: center; }
    .dm-ctx-sep { border-top: 1px solid #f3f4f6; margin: 4px 0; }

    /* ─── Modal ─── */
    .dm-modal-overlay {
        position: fixed; inset: 0; background: rgba(0,0,0,0.4);
        z-index: 10000; display: flex; align-items: center; justify-content: center;
    }
    .dm-modal {
        background: white; border-radius: 12px; width: 320px; padding: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .dm-modal-title { font-weight: 600; color: #111827; margin-bottom: 12px; font-size: 16px; }
    .dm-modal-input {
        width: 100%; border: 1px solid #d1d5db; border-radius: 6px; padding: 8px 12px;
        font-size: 14px; outline: none; margin-bottom: 16px;
    }
    .dm-modal-input:focus { border-color: var(--dm-primary); box-shadow: 0 0 0 2px rgba(241,85,30,0.15); }
    .dm-modal-actions { display: flex; justify-content: flex-end; gap: 8px; }
    .dm-btn-secondary {
        background: white; color: #374151; border: 1px solid #d1d5db;
        padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer;
    }
    .dm-btn-secondary:hover { background: #f9fafb; }

    /* ─── Toast ─── */
    .dm-toast {
        position: fixed;
        bottom: 24px;
        right: 24px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        padding: 12px 16px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        z-index: 9999;
        min-width: 240px;
        transition: all 0.25s ease;
        opacity: 0;
        transform: translateY(10px);
        pointer-events: none;
    }
    .dm-toast.show { opacity: 1; transform: translateY(0); }
    .dm-toast-icon {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
    }
    .dm-toast-icon.success { background: #d1fae5; color: #059669; }
    .dm-toast-icon.info { background: #dbeafe; color: #3b82f6; }
    .dm-toast-icon.danger { background: #fee2e2; color: #ef4444; }
    .dm-toast-title { font-weight: 600; color: #111827; }
    .dm-toast-msg { color: #6b7280; font-size: 12px; margin-top: 2px; }
</style>
@endpush

@push('scripts')
<script>
    let toastTimer;
    function showToast(title, msg, type = 'success') {
        const icons = { success: 'fa-check', info: 'fa-circle-info', danger: 'fa-xmark' };
        const toast = document.getElementById('toast');
        const tIcon = document.getElementById('toastIcon');
        if (!toast || !tIcon) return;
        tIcon.className = `dm-toast-icon ${type}`;
        tIcon.innerHTML = `<i class="fa-solid ${icons[type] || 'fa-check'}"></i>`;
        const tt = document.getElementById('toastTitle');
        const tm = document.getElementById('toastMsg');
        if (tt) tt.textContent = title;
        if (tm) tm.textContent = msg;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
    }

    document.addEventListener('livewire:initialized', () => {
        Livewire.on('dm-toast', (event) => {
            const data = event[0] || event; // Handle varying event formats
            showToast(data.title, data.message, data.type);
        });
    });
</script>
@endpush

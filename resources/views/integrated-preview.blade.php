<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Management - TallyCloud Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ─── Exact Filament/TallyCloud UI Variables ─── */
        :root {
            --primary: rgb(241, 85, 30);       /* Sugam Coral / #f1551e */
            --primary-hover: rgb(220, 72, 18);
            --page-bg: #f1f5f9;                 /* Filament page canvas */
            --sidebar-bg: #ffffff;
            --card-bg: #ffffff;
            --card-border: rgba(0, 0, 0, 0.05);
            --text-heading: #111827;
            --text-muted: #6b7280;
            --text-sidebar: #374151;
            --sidebar-active-bg: #f3f4f6;
            --sidebar-active-text: rgb(241, 85, 30);
            --input-border: #d1d5db;
            --input-bg: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--page-bg);
            color: var(--text-heading);
            height: 100vh;
            display: flex;
            overflow: hidden;
            font-size: 14px;
        }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: 256px;
            min-width: 256px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            padding: 16px 20px 12px;
            border-bottom: 1px solid #f3f4f6;
        }

        .sidebar-logo img {
            height: 38px;
        }

        .sidebar-logo-text {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .sidebar-logo-text .tally { color: var(--primary); }
        .sidebar-logo-text .cloud { color: #111827; }

        .sidebar-toggle {
            margin-left: auto;
            color: #9ca3af;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            color: var(--text-sidebar);
            font-size: 14px;
            font-weight: 500;
            transition: background 0.1s, color 0.1s;
            text-decoration: none;
            user-select: none;
        }

        .nav-item:hover {
            background-color: #f9fafb;
            color: #111827;
        }

        .nav-item.active {
            background-color: var(--sidebar-active-bg);
            color: var(--sidebar-active-text);
        }

        .nav-item .nav-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* ─── MAIN CONTENT ─── */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background-color: var(--page-bg);
        }

        /* Filament top bar */
        .topbar {
            height: 56px;
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 24px;
            gap: 12px;
        }

        .topbar-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        /* ─── PAGE CONTENT ─── */
        .page-content {
            flex: 1;
            overflow-y: auto;
            padding: 24px 32px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.5px;
            margin-bottom: 20px;
        }

        /* ─── FILAMENT CARD / SECTION ─── */
        .fi-section {
            background-color: var(--card-bg);
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .fi-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
        }

        .fi-section-icon {
            width: 20px;
            text-align: center;
            color: var(--primary);
            font-size: 16px;
        }

        .fi-section-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-heading);
        }

        .fi-section-body {
            padding: 20px;
        }

        /* ─── CLIENT SELECTOR BAR ─── */
        .client-bar {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .client-bar label {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .client-select {
            border: 1px solid var(--input-border);
            background: var(--input-bg);
            border-radius: 8px;
            padding: 7px 12px;
            font-size: 13px;
            color: var(--text-heading);
            outline: none;
            cursor: pointer;
            min-width: 260px;
        }

        .client-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(241, 85, 30, 0.15);
        }

        /* ─── BREADCRUMB ADDRESS BAR ─── */
        .address-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-bottom: 1px solid #f3f4f6;
            background-color: #fafafa;
        }

        .address-btn {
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
        }

        .address-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .address-path {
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
        }

        .address-path .crumb {
            color: #374151;
        }

        .address-path .crumb-sep {
            color: #9ca3af;
            font-size: 10px;
        }

        .address-path .crumb.active {
            color: #111827;
            font-weight: 600;
        }

        .search-input {
            border: 1px solid var(--input-border);
            border-radius: 8px;
            padding: 5px 12px 5px 32px;
            font-size: 12px;
            color: #374151;
            background: white;
            outline: none;
            width: 200px;
            position: relative;
        }

        .search-input:focus {
            border-color: var(--primary);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 11px;
        }

        /* ─── FOLDER GRID ─── */
        .folder-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            padding: 20px;
            min-height: 280px;
        }

        .folder-item {
            width: 108px;
            padding: 10px 8px;
            border-radius: 8px;
            border: 1px solid transparent;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            transition: all 0.12s ease;
            user-select: none;
        }

        .folder-item:hover {
            background-color: #f3f4f6;
            border-color: #e5e7eb;
        }

        .folder-item.selected {
            background-color: rgba(241, 85, 30, 0.08);
            border-color: var(--primary);
        }

        .folder-item .label {
            font-size: 11.5px;
            font-weight: 400;
            color: #111827;
            text-align: center;
            line-height: 1.3;
            word-break: break-word;
            max-width: 100%;
        }

        /* ─── CARD FOOTER / STATUS ─── */
        .card-footer {
            padding: 10px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #6b7280;
            background: #fafafa;
        }

        /* ─── PRIMARY BUTTON (matches Filament) ─── */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: var(--primary);
            color: white;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: background 0.1s;
            text-decoration: none;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        /* ─── CONTEXT MENU ─── */
        .context-menu {
            position: fixed;
            z-index: 1000;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            width: 160px;
            padding: 4px;
            display: none;
        }

        .context-menu.show { display: block; }

        .ctx-item {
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

        .ctx-item:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .ctx-item .icon { font-size: 12px; width: 14px; text-align: center; }
        .ctx-sep { border-top: 1px solid #f3f4f6; margin: 4px 0; }

        /* ─── NOTIFICATION TOAST ─── */
        .toast {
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

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            flex-shrink: 0;
        }

        .toast-icon.success { background: #d1fae5; color: #059669; }
        .toast-icon.info { background: #dbeafe; color: #3b82f6; }
        .toast-icon.danger { background: #fee2e2; color: #ef4444; }

        .toast-body .toast-title { font-weight: 600; color: #111827; }
        .toast-body .toast-msg { color: #6b7280; font-size: 12px; margin-top: 2px; }
    </style>
</head>
<body onclick="closeContextMenu()">

    <!-- ─── SIDEBAR (exact TallyCloud style) ─── -->
    <aside class="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <span class="sidebar-logo-text">
                <span class="tally">Tally</span><span class="cloud">Cloud</span>
            </span>
            <span class="sidebar-toggle">
                <i class="fa-solid fa-chevron-left" style="font-size:13px;"></i>
            </span>
        </div>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-house"></i></span>
                Dashboard
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-book-open"></i></span>
                Tally Management
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-users"></i></span>
                User Managements
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-cloud-arrow-up"></i></span>
                Backup/Restores
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-ticket"></i></span>
                Tickets
            </a>
            <a class="nav-item" href="#">
                <span class="nav-icon"><i class="fa-regular fa-gear"></i></span>
                Configuration
            </a>
            <!-- Active: Data Management -->
            <a class="nav-item active" href="#">
                <span class="nav-icon"><i class="fa-regular fa-folder-open"></i></span>
                Data Management
            </a>
        </nav>
    </aside>

    <!-- ─── MAIN CONTENT ─── -->
    <div class="main">

        <!-- Filament-style Top Bar -->
        <header class="topbar">
            <div class="topbar-avatar" title="Local Admin">LA</div>
        </header>

        <!-- Page Content -->
        <div class="page-content">

            <!-- Page Title (exact Filament bold h1) -->
            <h1 class="page-title">Data Management</h1>

            <!-- Client Account Selector (Filament section card) -->
            <div class="fi-section" style="margin-bottom: 16px;">
                <div class="fi-section-body" style="padding: 14px 20px;">
                    <div class="client-bar">
                        <label>Client Account:</label>
                        <select id="clientSelect" class="client-select" onchange="switchClient()">
                            <option>Local Test Account (http://localhost)</option>
                            <option>Acme Enterprises (acme.tallycloud.in)</option>
                            <option>Global Logistics Ltd (global.tallycloud.in)</option>
                        </select>
                        <span style="font-size:12px; color:#6b7280; margin-left: auto;">
                            <i class="fa-solid fa-circle" style="color:#22c55e; font-size:8px;"></i>
                            &nbsp;Server: <strong style="color:#111827;">127.0.0.1:7651</strong>
                        </span>
                    </div>
                </div>
            </div>

            <!-- File Explorer Section (Filament-style card with header) -->
            <div class="fi-section">

                <!-- Section header (matches Filament x-filament::section) -->
                <div class="fi-section-header">
                    <span class="fi-section-icon"><i class="fa-regular fa-folder-open"></i></span>
                    <span class="fi-section-title">File Explorer</span>
                    <div style="margin-left: auto; display: flex; gap: 8px; align-items: center;">
                        <button class="btn-primary" onclick="showToast('Upload', 'Select a ZIP file to upload to the server.', 'info')">
                            <i class="fa-solid fa-cloud-arrow-up" style="font-size: 12px;"></i> Upload
                        </button>
                    </div>
                </div>

                <!-- Address / Breadcrumb Bar -->
                <div class="address-bar">
                    <button class="address-btn" onclick="navigateUp()" title="Go Up">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button class="address-btn" onclick="refreshDir()" title="Refresh">
                        <i class="fa-solid fa-rotate-right"></i>
                    </button>
                    <div class="address-path">
                        <i class="fa-solid fa-hard-drive" style="color: var(--primary); font-size: 12px;"></i>
                        <div id="breadcrumb"></div>
                    </div>
                    <div class="search-wrap">
                        <i class="fa-solid fa-magnifying-glass search-icon"></i>
                        <input type="text" id="searchInput" class="search-input" placeholder="Search in folder..." oninput="renderGrid()">
                    </div>
                </div>

                <!-- Folder Grid -->
                <div id="folderGrid" class="folder-grid"></div>

                <!-- Card Footer (status bar) -->
                <div class="card-footer">
                    <span id="itemCount">0 items</span>
                    <span id="selectedLabel" style="color: var(--primary); font-weight: 500;"></span>
                </div>
            </div>

        </div>
    </div>

    <!-- Context Menu -->
    <div id="contextMenu" class="context-menu">
        <div class="ctx-item" onclick="ctxOpen()">
            <span class="icon"><i class="fa-regular fa-folder-open" style="color: var(--primary);"></i></span> Open
        </div>
        <div class="ctx-item" onclick="ctxDownload()">
            <span class="icon"><i class="fa-solid fa-download" style="color: #3b82f6;"></i></span> Download
        </div>
        <div class="ctx-sep"></div>
        <div class="ctx-item" onclick="ctxDelete()">
            <span class="icon"><i class="fa-regular fa-trash-can" style="color: #ef4444;"></i></span> Delete
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <div class="toast-icon success" id="toastIcon">
            <i class="fa-solid fa-check"></i>
        </div>
        <div class="toast-body">
            <div class="toast-title" id="toastTitle">Success</div>
            <div class="toast-msg" id="toastMsg">Operation completed.</div>
        </div>
    </div>

    <script>
        // ─── Data ───
        const store = {
            path: ['admin-panel'],
            data: {
                'admin-panel': [
                    { name: 'Company_10001', type: 'folder' },
                    { name: 'Company_10002', type: 'folder' },
                    { name: 'Backups_2026',  type: 'folder' },
                    { name: 'FinancialYear_2025_26', type: 'folder' },
                    { name: '99999.tsf', type: 'file', ext: 'tsf', size: '2.4 GB' },
                    { name: 'TallyBackup_Full.zip', type: 'file', ext: 'zip', size: '1.8 GB' },
                    { name: 'session_lock.tmp', type: 'file', ext: 'tmp', size: '12 MB' },
                ],
                'Company_10001': [
                    { name: 'Data_2026', type: 'folder' },
                    { name: 'Logs', type: 'folder' },
                    { name: '99999.tsf', type: 'file', ext: 'tsf', size: '1.2 GB' },
                    { name: 'Manager.log', type: 'file', ext: 'log', size: '4 MB' },
                ],
                'Backups_2026': [
                    { name: 'Backup_Aug_10.zip', type: 'file', ext: 'zip', size: '1.5 GB' },
                    { name: 'Backup_Aug_12.zip', type: 'file', ext: 'zip', size: '1.6 GB' },
                ]
            }
        };

        let selected = null;

        // Yellow folder SVG with white paper (matches screenshot look)
        const folderSVG = `
            <svg viewBox="0 0 100 100" width="54" height="54">
                <path d="M12,24 C12,20 15,17 19,17 L38,17 C41,17 44,19 46,22 L51,28 L81,28 C85,28 88,31 88,35 L88,74 C88,78 85,81 81,81 L19,81 C15,81 12,78 12,74 Z" fill="#ca8a04"/>
                <rect x="27" y="11" width="36" height="40" rx="2" fill="#ffffff" stroke="#d1d5db" stroke-width="1.5"/>
                <line x1="34" y1="20" x2="56" y2="20" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="34" y1="26" x2="50" y2="26" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="34" y1="32" x2="53" y2="32" stroke="#d1d5db" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M10,34 C10,30 13,27 17,27 L83,27 C87,27 90,30 90,34 L90,75 C90,79 87,82 83,82 L17,82 C13,82 10,79 10,75 Z" fill="#fbbf24"/>
            </svg>`;

        function fileIcon(item) {
            if (item.type === 'folder') return folderSVG;
            const icons = {
                zip:  { icon: 'fa-file-zipper', color: '#7c3aed' },
                tsf:  { icon: 'fa-database',    color: '#2563eb' },
                log:  { icon: 'fa-file-lines',  color: '#6b7280' },
                tmp:  { icon: 'fa-file-circle-exclamation', color: '#dc2626' },
            };
            const f = icons[item.ext] || { icon: 'fa-file', color: '#6b7280' };
            return `<div style="width:54px;height:54px;display:flex;align-items:center;justify-content:center;font-size:28px;color:${f.color};"><i class="fa-solid ${f.icon}"></i></div>`;
        }

        function renderGrid() {
            const folder = store.path[store.path.length - 1];
            const items  = store.data[folder] || [];
            const q = document.getElementById('searchInput').value.toLowerCase();
            const filtered = items.filter(i => i.name.toLowerCase().includes(q));

            // Breadcrumbs
            document.getElementById('breadcrumb').innerHTML = store.path.map((p, idx) => {
                const sep = idx < store.path.length - 1 ? `<span class="crumb-sep" style="margin:0 4px;">/</span>` : '';
                const cls = idx === store.path.length - 1 ? 'crumb active' : 'crumb';
                return `<span class="${cls}">${p}</span>${sep}`;
            }).join('');

            document.getElementById('itemCount').textContent = `${filtered.length} item${filtered.length !== 1 ? 's' : ''}`;
            document.getElementById('selectedLabel').textContent = '';
            selected = null;

            const grid = document.getElementById('folderGrid');
            grid.innerHTML = '';
            filtered.forEach(item => {
                const el = document.createElement('div');
                el.className = 'folder-item';
                el.innerHTML = fileIcon(item) + `<span class="label">${item.name}</span>`;
                el.onclick = e => { e.stopPropagation(); selectItem(el, item); };
                el.ondblclick = e => { e.stopPropagation(); openItem(item); };
                el.oncontextmenu = e => { e.preventDefault(); e.stopPropagation(); selectItem(el, item); showCtx(e.clientX, e.clientY); };
                grid.appendChild(el);
            });
        }

        function selectItem(el, item) {
            document.querySelectorAll('.folder-item').forEach(e => e.classList.remove('selected'));
            el.classList.add('selected');
            selected = item;
            document.getElementById('selectedLabel').textContent = `"${item.name}" selected`;
        }

        function openItem(item) {
            if (item.type === 'folder') {
                if (!store.data[item.name]) {
                    store.data[item.name] = [
                        { name: 'TallyData', type: 'folder' },
                        { name: '99999.tsf', type: 'file', ext: 'tsf', size: '750 MB' }
                    ];
                }
                store.path.push(item.name);
                document.getElementById('searchInput').value = '';
                renderGrid();
            } else {
                showToast('File', `Opened: ${item.name}`, 'info');
            }
        }

        function navigateUp() {
            if (store.path.length > 1) {
                store.path.pop();
                renderGrid();
            }
        }

        function refreshDir() {
            renderGrid();
            showToast('Refreshed', 'Directory reloaded from server.', 'success');
        }

        function switchClient() {
            store.path = ['admin-panel'];
            document.getElementById('searchInput').value = '';
            renderGrid();
            showToast('Switched', 'Client workspace loaded.', 'success');
        }

        // ─── Context Menu ───
        function showCtx(x, y) {
            const menu = document.getElementById('contextMenu');
            menu.style.left = x + 'px';
            menu.style.top  = y + 'px';
            menu.classList.add('show');
        }

        function closeContextMenu() {
            document.getElementById('contextMenu').classList.remove('show');
        }

        function ctxOpen()     { if (selected) openItem(selected); closeContextMenu(); }
        function ctxDownload() { if (selected) showToast('Download', `Downloading ${selected.name}...`, 'info'); closeContextMenu(); }
        function ctxDelete()   {
            if (selected) {
                const folder = store.path[store.path.length - 1];
                store.data[folder] = store.data[folder].filter(i => i.name !== selected.name);
                showToast('Deleted', `${selected.name} has been removed.`, 'danger');
                renderGrid();
            }
            closeContextMenu();
        }

        // ─── Toast ───
        let toastTimer;
        function showToast(title, msg, type = 'success') {
            const icons = { success: 'fa-check', info: 'fa-circle-info', danger: 'fa-xmark' };
            const toast = document.getElementById('toast');
            const tIcon = document.getElementById('toastIcon');
            tIcon.className = `toast-icon ${type}`;
            tIcon.innerHTML = `<i class="fa-solid ${icons[type]}"></i>`;
            document.getElementById('toastTitle').textContent = title;
            document.getElementById('toastMsg').textContent   = msg;
            toast.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
        }

        // ─── Init ───
        renderGrid();
    </script>
</body>
</html>

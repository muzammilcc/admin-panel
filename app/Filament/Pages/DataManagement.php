<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Livewire\WithFileUploads;

class DataManagement extends Page
{
    use WithFileUploads;
    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static string $view = 'filament.pages.data-management';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Data Management';

    protected static ?string $title = 'Data Management';

    public array $currentPath = ['Client data'];
    public array $files = [];
    public string $searchQuery = '';
    public $uploadFile;

    // The base directory path
    protected string $baseDir = 'D:\\Client data';

    public function mount()
    {
        $this->cleanupTrash();
        $this->loadDirectory();
    }

    protected function cleanupTrash()
    {
        $trashDir = $this->baseDir . DIRECTORY_SEPARATOR . '.Trash';
        if (!\Illuminate\Support\Facades\File::exists($trashDir)) {
            return;
        }

        $threshold = now()->subDays(15)->timestamp;
        
        $entries = @scandir($trashDir);
        if ($entries === false) {
            return;
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            
            $path = $trashDir . DIRECTORY_SEPARATOR . $entry;
            
            // Check modified time
            $mtime = false;
            if (preg_match('/_(\d{8}_\d{6})(?:\.[^.]+)?$/', $entry, $matches)) {
                $deletedAt = \DateTime::createFromFormat('Ymd_His', $matches[1]);
                if ($deletedAt) {
                    $mtime = $deletedAt->getTimestamp();
                }
            }
            
            if ($mtime === false) {
                $mtime = @filemtime($path);
            }

            if ($mtime !== false && $mtime < $threshold) {
                if (\Illuminate\Support\Facades\File::isDirectory($path)) {
                    \Illuminate\Support\Facades\File::deleteDirectory($path);
                } else {
                    \Illuminate\Support\Facades\File::delete($path);
                }
            }
        }
    }

    public function loadDirectory()
    {
        $path = $this->getCurrentFullPath();
        
        if (!is_dir($path)) {
            $this->files = [];
            return;
        }

        $items = [];
        
        $entries = @scandir($path);
        if ($entries === false) {
            $this->files = [];
            return;
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === '.Trash') {
                continue;
            }

            // Apply search filter
            if ($this->searchQuery && stripos($entry, $this->searchQuery) === false) {
                continue;
            }

            $fullPath = $path . DIRECTORY_SEPARATOR . $entry;
            
            if (is_dir($fullPath)) {
                $items[] = [
                    'name' => $entry,
                    'type' => 'folder',
                ];
            } else {
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
                $size = @filesize($fullPath);
                
                $items[] = [
                    'name' => $entry,
                    'type' => 'file',
                    'ext' => strtolower($ext),
                    'size' => $this->formatBytes($size ?: 0),
                ];
            }
        }

        // Sort folders first, then files
        usort($items, function ($a, $b) {
            if ($a['type'] === $b['type']) {
                return strnatcasecmp($a['name'], $b['name']);
            }
            return $a['type'] === 'folder' ? -1 : 1;
        });

        $this->files = $items;
    }

    protected function getCurrentFullPath(): string
    {
        // Build the path from $currentPath array, starting from baseDir
        $relativePathParts = array_slice($this->currentPath, 1);
        $relativePath = implode(DIRECTORY_SEPARATOR, $relativePathParts);
        
        if (empty($relativePath)) {
            return $this->baseDir;
        }
        
        return $this->baseDir . DIRECTORY_SEPARATOR . $relativePath;
    }

    public function openFolder($folderName)
    {
        // Prevent path traversal
        if (str_contains($folderName, '..') || str_contains($folderName, '/') || str_contains($folderName, '\\')) {
            return;
        }
        
        $targetPath = $this->getCurrentFullPath() . DIRECTORY_SEPARATOR . $folderName;
        
        if (\Illuminate\Support\Facades\File::isDirectory($targetPath)) {
            $this->currentPath[] = $folderName;
            $this->loadDirectory();
        }
    }

    public function navigateUp()
    {
        if (count($this->currentPath) > 1) {
            array_pop($this->currentPath);
            $this->loadDirectory();
        }
    }

    public function createItem($type, $name)
    {
        $name = trim($name);
        
        if (empty($name)) {
            return;
        }

        if (str_contains($name, '..') || str_contains($name, '/') || str_contains($name, '\\')) {
            $this->dispatch('dm-toast', title: 'Error', message: 'Invalid characters in name.', type: 'danger');
            return;
        }

        $targetPath = $this->getCurrentFullPath() . DIRECTORY_SEPARATOR . $name;

        if (\Illuminate\Support\Facades\File::exists($targetPath)) {
            $this->dispatch('dm-toast', title: 'Error', message: 'An item with this name already exists.', type: 'danger');
            return;
        }

        try {
            if ($type === 'folder') {
                \Illuminate\Support\Facades\File::makeDirectory($targetPath, 0755, true);
                $this->dispatch('dm-toast', title: 'Created', message: "Folder '{$name}' created.", type: 'success');
            } elseif ($type === 'file') {
                \Illuminate\Support\Facades\File::put($targetPath, '');
                $this->dispatch('dm-toast', title: 'Created', message: "File '{$name}' created.", type: 'success');
            }
            $this->loadDirectory();
        } catch (\Exception $e) {
            $this->dispatch('dm-toast', title: 'Error', message: 'Failed to create item.', type: 'danger');
        }
    }

    public function downloadItem($itemName)
    {
        if (str_contains($itemName, '..') || str_contains($itemName, '/') || str_contains($itemName, '\\')) {
            return;
        }

        $targetPath = $this->getCurrentFullPath() . DIRECTORY_SEPARATOR . $itemName;

        if (!\Illuminate\Support\Facades\File::exists($targetPath)) {
            $this->dispatch('dm-toast', title: 'Error', message: 'Item not found.', type: 'danger');
            return;
        }

        if (\Illuminate\Support\Facades\File::isFile($targetPath)) {
            return response()->download($targetPath);
        }

        if (\Illuminate\Support\Facades\File::isDirectory($targetPath)) {
            $zipFileName = $itemName . '_' . date('Ymd_His') . '.zip';
            $zipPath = storage_path('app/temp/' . $zipFileName);

            if (!\Illuminate\Support\Facades\File::exists(storage_path('app/temp'))) {
                \Illuminate\Support\Facades\File::makeDirectory(storage_path('app/temp'), 0755, true);
            }

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($targetPath),
                    \RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = substr($filePath, strlen($targetPath) + 1);
                        $zip->addFile($filePath, $relativePath);
                    }
                }
                $zip->close();
                
                return response()->download($zipPath)->deleteFileAfterSend(true);
            } else {
                $this->dispatch('dm-toast', title: 'Error', message: 'Failed to create zip archive.', type: 'danger');
            }
        }
    }

    public function deleteItem($itemName)
    {
        if (str_contains($itemName, '..') || str_contains($itemName, '/') || str_contains($itemName, '\\')) {
            return;
        }

        $targetPath = $this->getCurrentFullPath() . DIRECTORY_SEPARATOR . $itemName;

        if (\Illuminate\Support\Facades\File::exists($targetPath)) {
            $trashDir = $this->baseDir . DIRECTORY_SEPARATOR . '.Trash';
            if (!\Illuminate\Support\Facades\File::exists($trashDir)) {
                \Illuminate\Support\Facades\File::makeDirectory($trashDir, 0755, true);
            }

            $timestamp = date('Ymd_His');
            $extension = pathinfo($itemName, PATHINFO_EXTENSION);
            $filenameWithoutExt = pathinfo($itemName, PATHINFO_FILENAME);
            
            $newFilename = $extension ? "{$filenameWithoutExt}_{$timestamp}.{$extension}" : "{$filenameWithoutExt}_{$timestamp}";
            $trashPath = $trashDir . DIRECTORY_SEPARATOR . $newFilename;

            \Illuminate\Support\Facades\File::move($targetPath, $trashPath);

            $this->loadDirectory();
            
            // Dispatch browser event for toast
            $this->dispatch('dm-toast', title: 'Deleted', message: "{$itemName} has been removed.", type: 'danger');
        }
    }

    protected function formatBytes($bytes, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    public function updatedUploadFile()
    {
        if (!$this->uploadFile) {
            return;
        }

        try {
            $originalName = $this->uploadFile->getClientOriginalName();
            
            // Prevent path traversal in original name just in case
            if (str_contains($originalName, '..') || str_contains($originalName, '/') || str_contains($originalName, '\\')) {
                $this->dispatch('dm-toast', title: 'Error', message: 'Invalid file name.', type: 'danger');
                $this->uploadFile = null;
                $this->dispatch('dm-upload-complete');
                return;
            }

            $targetPath = $this->getCurrentFullPath() . DIRECTORY_SEPARATOR . $originalName;

            if (\Illuminate\Support\Facades\File::exists($targetPath)) {
                $this->dispatch('dm-toast', title: 'Error', message: 'A file with this name already exists in this folder.', type: 'danger');
                $this->uploadFile = null;
                $this->dispatch('dm-upload-complete');
                return;
            }

            // Move the file
            $this->uploadFile->storeAs('', $originalName, ['disk' => 'local']); // Or use native move
            \Illuminate\Support\Facades\File::move($this->uploadFile->getRealPath(), $targetPath);

            $this->uploadFile = null;
            $this->loadDirectory();
            $this->dispatch('dm-toast', title: 'Uploaded', message: "{$originalName} has been uploaded successfully.", type: 'success');
            $this->dispatch('dm-upload-complete');

        } catch (\Exception $e) {
            $this->uploadFile = null;
            $this->dispatch('dm-toast', title: 'Error', message: 'An error occurred during upload.', type: 'danger');
            $this->dispatch('dm-upload-complete');
        }
    }
}

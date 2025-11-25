<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        return [
            'id' => md5($this->resource['path']),
            'name' => $this->resource['name'],
            'path' => $this->resource['path'],
            'type' => $this->resource['type'],
            'category' => $this->getCategory($this->resource['type']),
            'size' => $this->resource['size'] ?? 0,
            'formatted_size' => $this->resource['formatted_size'] ?? '0 B',
            'mime_type' => $this->resource['mime_type'] ?? 'application/octet-stream',
            'extension' => strtolower($this->resource['extension'] ?? ''),
            'modified' => $this->resource['modified'] ?? null,
            'formatted_modified' => $this->resource['formatted_modified'] ?? null,
            'is_viewable' => $this->isViewable(),
            'download_url' => $this->getDownloadUrl(),
            'view_url' => $this->getViewUrl(),
            'delete_url' => $this->getDeleteUrl(),
            'icon' => $this->getIcon(),
            'color' => $this->getColor()
        ];
    }

    /**
     * Get the category of the file
     */
    private function getCategory(string $type): string
    {
        switch ($type) {
            case 'image':
                return 'images';
            case 'document':
                return 'documents';
            case 'spreadsheet':
                return 'spreadsheets';
            case 'presentation':
                return 'presentations';
            case 'archive':
                return 'archives';
            case 'directory':
                return 'folders';
            default:
                return 'other';
        }
    }

    /**
     * Check if file is viewable in browser
     */
    private function isViewable(): bool
    {
        $viewableMimeTypes = [
            'text/plain', 'text/html', 'text/css', 'text/javascript',
            'application/json', 'application/xml', 'image/jpeg', 'image/png',
            'image/gif', 'image/webp', 'application/pdf'
        ];

        return in_array($this->resource['mime_type'] ?? '', $viewableMimeTypes);
    }

    /**
     * Get download URL
     */
    private function getDownloadUrl(): ?string
    {
        if ($this->resource['type'] === 'directory') {
            return null;
        }

        return route('filemanager.download', [
            'path' => base64_encode($this->resource['path'])
        ]);
    }

    /**
     * Get view URL
     */
    private function getViewUrl(): ?string
    {
        if ($this->resource['type'] === 'directory') {
            return null;
        }

        if (!$this->isViewable()) {
            return null;
        }

        return route('filemanager.view', [
            'path' => base64_encode($this->resource['path'])
        ]);
    }

    /**
     * Get delete URL
     */
    private function getDeleteUrl(): ?string
    {
        if ($this->resource['type'] === 'directory') {
            return route('filemanager.delete.folder');
        }

        return route('filemanager.delete.file');
    }

    /**
     * Get file icon based on type
     */
    private function getIcon(): string
    {
        $extension = strtolower($this->resource['extension'] ?? '');
        
        $iconMap = [
            // Images
            'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg' => 'image',
            
            // Documents
            'pdf' => 'file-pdf',
            'doc', 'docx' => 'file-word',
            'txt', 'rtf' => 'file-text',
            'md' => 'file-code',
            
            // Spreadsheets
            'xls', 'xlsx', 'csv' => 'file-excel',
            
            // Presentations
            'ppt', 'pptx' => 'file-powerpoint',
            
            // Archives
            'zip', 'rar', '7z', 'tar', 'gz' => 'file-archive',
            
            // Code files
            'php', 'js', 'css', 'html', 'xml', 'json' => 'file-code',
            
            // Executables
            'exe', 'app', 'deb', 'dmg' => 'application',
            
            // Video
            'mp4', 'avi', 'mov', 'wmv', 'flv' => 'video',
            
            // Audio
            'mp3', 'wav', 'flac', 'aac' => 'file-audio',
        ];

        if (isset($iconMap[$extension])) {
            return $iconMap[$extension];
        }

        return 'file';
    }

    /**
     * Get file color based on type
     */
    private function getColor(): string
    {
        $typeColors = [
            'image' => '#28a745',
            'document' => '#007bff',
            'spreadsheet' => '#28a745',
            'presentation' => '#fd7e14',
            'archive' => '#6f42c1',
            'directory' => '#6c757d',
            'file' => '#6c757d'
        ];

        return $typeColors[$this->resource['type']] ?? '#6c757d';
    }
}

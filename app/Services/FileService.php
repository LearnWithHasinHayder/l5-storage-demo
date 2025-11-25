<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FileService
{
    protected string $disk = 'public';

    /**
     * Get all files and directories with metadata
     */
    public function getFilesAndDirectories(): array
    {
        try {
            $files = $this->getFiles();
            $directories = $this->getDirectories();

            return [
                'files' => $files,
                'directories' => $directories,
                'summary' => $this->getStorageSummary()
            ];
        } catch (\Exception $e) {
            Log::error('Error fetching files and directories: ' . $e->getMessage());
            throw new \Exception('Failed to retrieve file listing');
        }
    }

    /**
     * Get files with metadata
     */
    public function getFiles(): array
    {
        try {
            $files = collect(Storage::disk($this->disk)->allFiles())
                ->map(function ($file) {
                    try {
                        $path = $file;
                        $size = Storage::disk($this->disk)->size($path);
                        $lastModified = Storage::disk($this->disk)->lastModified($path);

                        return [
                            'name' => basename($path),
                            'path' => $path,
                            'size' => $size,
                            'formatted_size' => $this->formatBytes($size),
                            'type' => $this->getFileType($path),
                            'mime_type' => $this->getMimeType($path),
                            'modified' => $lastModified,
                            'formatted_modified' => date('Y-m-d H:i:s', $lastModified),
                            'extension' => pathinfo($path, PATHINFO_EXTENSION)
                        ];
                    } catch (\Exception $e) {
                        Log::warning("Error processing file {$path}: " . $e->getMessage());
                        return null;
                    }
                })
                ->filter()
                ->values()
                ->toArray();

            return $files;
        } catch (\Exception $e) {
            Log::error('Error getting files: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get directories with metadata
     */
    public function getDirectories(): array
    {
        try {
            $directories = collect(Storage::disk($this->disk)->allDirectories())
                ->map(function ($dir) {
                    try {
                        $files = Storage::disk($this->disk)->allFiles($dir);
                        $subdirectories = Storage::disk($this->disk)->allDirectories($dir);

                        return [
                            'name' => basename($dir),
                            'path' => $dir,
                            'file_count' => count($files),
                            'subdirectory_count' => count($subdirectories),
                            'type' => 'directory'
                        ];
                    } catch (\Exception $e) {
                        Log::warning("Error processing directory {$dir}: " . $e->getMessage());
                        return null;
                    }
                })
                ->filter()
                ->values()
                ->toArray();

            return $directories;
        } catch (\Exception $e) {
            Log::error('Error getting directories: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Upload multiple files with proper error handling
     */
    public function uploadFiles(array $files, string $folder = ''): array
    {
        $uploadedFiles = [];
        $errors = [];

        foreach ($files as $index => $file) {
            try {
                if (!$file instanceof UploadedFile) {
                    throw new \InvalidArgumentException("Item {$index} is not a valid file");
                }

                $filename = $this->generateUniqueFilename($file);
                $path = $this->buildPath($folder, $filename);

                // Validate file content
                if (!$this->isValidFile($file)) {
                    throw new \Exception('File content validation failed');
                }

                // Upload file
                $storedPath = $file->storeAs($folder, $filename, $this->disk);

                $uploadedFiles[] = [
                    'original_name' => $file->getClientOriginalName(),
                    'stored_name' => $filename,
                    'path' => $storedPath,
                    'size' => $file->getSize(),
                    'formatted_size' => $this->formatBytes($file->getSize()),
                    'mime_type' => $file->getMimeType()
                ];

                Log::info("File uploaded successfully: {$storedPath}");
            } catch (\Exception $e) {
                $errorMessage = "Failed to upload file '{$file->getClientOriginalName()}': " . $e->getMessage();
                $errors[] = $errorMessage;
                Log::error($errorMessage);
            }
        }

        return [
            'uploaded_files' => $uploadedFiles,
            'errors' => $errors,
            'success_count' => count($uploadedFiles),
            'error_count' => count($errors)
        ];
    }

    /**
     * Create a new folder
     */
    public function createFolder(string $folderName, string $parentFolder = ''): array
    {
        try {
            $folderPath = $this->buildPath($parentFolder, $folderName);

            // Security check: prevent directory traversal
            if ($this->containsInvalidPath($folderPath)) {
                throw new \Exception('Invalid folder path detected');
            }

            // Check if folder already exists
            if (Storage::disk($this->disk)->exists($folderPath)) {
                throw new \Exception("Folder '{$folderName}' already exists");
            }

            // Create directory
            Storage::disk($this->disk)->makeDirectory($folderPath);

            Log::info("Folder created successfully: {$folderPath}");

            return [
                'success' => true,
                'folder_name' => $folderName,
                'folder_path' => $folderPath
            ];
        } catch (\Exception $e) {
            Log::error("Error creating folder '{$folderName}': " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete files (single or multiple)
     */
    public function deleteFiles(array $filePaths): array
    {
        $deletedFiles = [];
        $errors = [];

        foreach ($filePaths as $filePath) {
            try {
                // Security check
                $cleanPath = $this->sanitizePath($filePath);

                if (!$this->isValidPath($cleanPath)) {
                    throw new \Exception('Invalid file path');
                }

                if (!Storage::disk($this->disk)->exists($cleanPath)) {
                    throw new \Exception("File does not exist: " . basename($cleanPath));
                }

                Storage::disk($this->disk)->delete($cleanPath);
                $deletedFiles[] = basename($cleanPath);

                Log::info("File deleted successfully: {$cleanPath}");
            } catch (\Exception $e) {
                $errorMessage = "Failed to delete file '" . basename($filePath) . "': " . $e->getMessage();
                $errors[] = $errorMessage;
                Log::error($errorMessage);
            }
        }

        return [
            'deleted_files' => $deletedFiles,
            'errors' => $errors,
            'success_count' => count($deletedFiles),
            'error_count' => count($errors)
        ];
    }

    /**
     * Delete empty directories
     */
    public function deleteFolders(array $folderPaths): array
    {
        $deletedFolders = [];
        $errors = [];

        foreach ($folderPaths as $folderPath) {
            try {
                // Security check
                $cleanPath = $this->sanitizePath($folderPath);

                if (!$this->isValidPath($cleanPath)) {
                    throw new \Exception('Invalid folder path');
                }

                if (!Storage::disk($this->disk)->exists($cleanPath)) {
                    throw new \Exception("Folder does not exist: " . basename($cleanPath));
                }

                // Check if folder is empty
                $files = Storage::disk($this->disk)->allFiles($cleanPath);
                if (!empty($files)) {
                    throw new \Exception("Folder '" . basename($cleanPath) . "' is not empty");
                }

                Storage::disk($this->disk)->deleteDirectory($cleanPath);
                $deletedFolders[] = basename($cleanPath);

                Log::info("Folder deleted successfully: {$cleanPath}");
            } catch (\Exception $e) {
                $errorMessage = "Failed to delete folder '" . basename($folderPath) . "': " . $e->getMessage();
                $errors[] = $errorMessage;
                Log::error($errorMessage);
            }
        }

        return [
            'deleted_folders' => $deletedFolders,
            'errors' => $errors,
            'success_count' => count($deletedFolders),
            'error_count' => count($errors)
        ];
    }

    /**
     * Get file content for viewing
     */
    public function getFileContent(string $path): array
    {
        try {
            $cleanPath = $this->sanitizePath(base64_decode($path));

            if (!$this->isValidPath($cleanPath)) {
                throw new \Exception('Invalid file path');
            }

            if (!Storage::disk($this->disk)->exists($cleanPath)) {
                throw new \Exception('File not found');
            }

            $fileSize = Storage::disk($this->disk)->size($cleanPath);

            // Limit file size for viewing (10MB)
            if ($fileSize > 10 * 1024 * 1024) {
                throw new \Exception('File too large to view (max 10MB)');
            }

            $content = Storage::disk($this->disk)->get($cleanPath);
            $mimeType = mime_content_type(storage_path("app/public/{$cleanPath}"));

            // Only allow text-based files
            if (!$this->isTextFile($mimeType)) {
                throw new \Exception('File type not supported for viewing');
            }

            return [
                'success' => true,
                'content' => $content,
                'filename' => basename($cleanPath),
                'size' => $fileSize,
                'formatted_size' => $this->formatBytes($fileSize),
                'mime_type' => $mimeType,
                'path' => $cleanPath
            ];
        } catch (\Exception $e) {
            Log::error("Error getting file content: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get storage summary information
     */
    public function getStorageSummary(): array
    {
        try {
            $totalSize = $this->calculateDirectorySize($this->disk);
            $fileCount = count(Storage::disk($this->disk)->allFiles());
            $folderCount = count(Storage::disk($this->disk)->allDirectories());
            $diskSpace = disk_total_space(storage_path());
            $freeSpace = disk_free_space(storage_path());

            return [
                'total_files' => $fileCount,
                'total_folders' => $folderCount,
                'total_size' => $totalSize,
                'formatted_total_size' => $this->formatBytes($totalSize),
                'disk_total_space' => $diskSpace,
                'formatted_disk_total_space' => $this->formatBytes($diskSpace),
                'disk_free_space' => $freeSpace,
                'formatted_disk_free_space' => $this->formatBytes($freeSpace),
                'disk_usage_percentage' => round((($diskSpace - $freeSpace) / $diskSpace) * 100, 2)
            ];
        } catch (\Exception $e) {
            Log::error('Error calculating storage summary: ' . $e->getMessage());
            return [];
        }
    }

    // Private helper methods

    private function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $nameWithoutExtension = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $timestamp = time();
        $randomString = substr(md5(uniqid()), 0, 8);

        return "{$timestamp}_{$randomString}_{$nameWithoutExtension}.{$extension}";
    }

    private function buildPath(string $folder, string $filename): string
    {
        $folder = trim($folder, '/');
        return $folder ? "{$folder}/{$filename}" : $filename;
    }

    private function containsInvalidPath(string $path): bool
    {
        // Prevent directory traversal attacks
        return strpos($path, '..') !== false || strpos($path, './') !== false;
    }

    private function sanitizePath(string $path): string
    {
        // Remove any attempt at directory traversal
        return str_replace(['../', '..\\', './', '.\\'], '', $path);
    }

    private function isValidPath(string $path): bool
    {
        // Allow only safe characters and prevent traversal
        return !preg_match('/[^\w\-_\/\.]/', $path) && !$this->containsInvalidPath($path);
    }

    private function isValidFile(UploadedFile $file): bool
    {
        // Check file content signature (basic check)
        $handle = fopen($file->getPathname(), 'rb');
        if (!$handle) {
            return false;
        }

        $header = fread($handle, 512);
        fclose($handle);

        // Basic malicious file detection (can be extended)
        $maliciousPatterns = [
            '<?php', '<?=', '<script', 'javascript:', 'vbscript:',
            'onload=', 'onerror=', 'onclick='
        ];

        foreach ($maliciousPatterns as $pattern) {
            if (stripos($header, $pattern) !== false) {
                return false;
            }
        }

        return true;
    }

    private function getFileType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg'];
        $documentExtensions = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
        $spreadsheetExtensions = ['xls', 'xlsx', 'csv'];
        $presentationExtensions = ['ppt', 'pptx'];
        $archiveExtensions = ['zip', 'rar', '7z', 'tar', 'gz'];

        if (in_array($extension, $imageExtensions)) return 'image';
        if (in_array($extension, $documentExtensions)) return 'document';
        if (in_array($extension, $spreadsheetExtensions)) return 'spreadsheet';
        if (in_array($extension, $presentationExtensions)) return 'presentation';
        if (in_array($extension, $archiveExtensions)) return 'archive';

        return 'file';
    }

    private function isTextFile(string $mimeType): bool
    {
        $textMimeTypes = [
            'text/plain', 'text/html', 'text/css', 'text/javascript',
            'application/json', 'application/xml', 'text/xml',
            'application/x-php', 'text/x-php'
        ];

        return in_array($mimeType, $textMimeTypes);
    }

    private function calculateDirectorySize(string $disk): int
    {
        $totalSize = 0;
        $files = Storage::disk($disk)->allFiles();

        foreach ($files as $file) {
            try {
                $totalSize += Storage::disk($disk)->size($file);
            } catch (\Exception $e) {
                Log::warning("Could not get size for file: {$file}");
            }
        }

        return $totalSize;
    }

    private function formatBytes(int $size): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = floor((strlen($size) - 1) / 3);
        return sprintf("%.2f", $size / pow(1024, $factor)) . ' ' . $units[$factor];
    }

    private function getMimeType(string $path): string
    {
        $fullPath = storage_path("app/public/{$path}");
        if (file_exists($fullPath)) {
            return mime_content_type($fullPath);
        }
        return 'application/octet-stream';
    }
}

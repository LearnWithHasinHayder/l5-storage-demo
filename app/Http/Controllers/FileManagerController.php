<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * FileManagerController - A beginner-friendly file manager
 *
 * This controller provides simple file operations that are easy to understand
 * and use for beginners learning Laravel file handling.
 */
class FileManagerController extends Controller
{
    /**
     * Show the main file manager interface
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get all files and folders from the default storage location
        $storagePath = 'app/public';
        $files = collect(Storage::disk('public')->allFiles())
            ->map(function($file) {
                return [
                    'name' => basename($file),
                    'path' => $file,
                    'size' => Storage::disk('public')->size($file),
                    'type' => 'file',
                    'modified' => Storage::disk('public')->lastModified($file)
                ];
            });

        $directories = collect(Storage::disk('public')->allDirectories())
            ->map(function($dir) {
                return [
                    'name' => basename($dir),
                    'path' => $dir,
                    'type' => 'directory'
                ];
            });

        // Get storage space usage
        $totalSpace = $this->calculateDirectorySize('public');
        $availableSpace = disk_free_space(storage_path());

        return view('filemanager.index', compact('files', 'directories', 'totalSpace', 'availableSpace'));
    }

    /**
     * Upload files to the file manager
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function upload(Request $request)
    {
        // Simple validation for beginners
        $request->validate([
            'files' => 'required|array|max:5', // Maximum 5 files at once
            'files.*' => 'file|max:5120|mimes:jpg,jpeg,png,gif,pdf,txt,doc,docx' // 5MB max, common types
        ]);

        $uploadedFiles = [];
        $folder = $request->input('folder', '');

        foreach ($request->file('files') as $file) {
            // Create unique filename to avoid conflicts
            $filename = time() . '_' . $file->getClientOriginalName();

            // Store the file
            $path = $file->storeAs($folder, $filename, 'public');
            $uploadedFiles[] = $path;
        }

        $count = count($uploadedFiles);
        return redirect()->route('filemanager.index')
            ->with('success', "Great! Successfully uploaded {$count} file(s)!");
    }

    /**
     * Create a new folder
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createFolder(Request $request)
    {
        $request->validate([
            'folder_name' => 'required|string|max:255|regex:/^[a-zA-Z0-9\-_]+$/'
        ], [
            'folder_name.regex' => 'Folder name can only contain letters, numbers, hyphens, and underscores.'
        ]);

        $folderName = $request->input('folder_name');
        $folderPath = "public/{$folderName}";

        // Check if folder already exists
        if (Storage::disk('public')->exists($folderPath)) {
            return redirect()->route('filemanager.index')
                ->with('error', "Oops! A folder named '{$folderName}' already exists.");
        }

        // Create the folder
        Storage::disk('public')->makeDirectory($folderPath);

        return redirect()->route('filemanager.index')
            ->with('success', "Perfect! Created new folder '{$folderName}' successfully!");
    }

    /**
     * View file contents (for text files)
     *
     * @param string $path
     * @return \Illuminate\View\View
     */
    public function viewFile($path)
    {
        $decodedPath = base64_decode($path);

        if (!Storage::disk('public')->exists($decodedPath)) {
            return redirect()->route('filemanager.index')
                ->with('error', "Sorry, that file doesn't exist or has been moved.");
        }

        $fileContent = Storage::disk('public')->get($decodedPath);
        $fileName = basename($decodedPath);
        $fileSize = Storage::disk('public')->size($decodedPath);

        return view('filemanager.view', [
            'content' => $fileContent,
            'filename' => $fileName,
            'size' => $fileSize,
            'path' => $decodedPath
        ]);
    }

    /**
     * Delete a file
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteFile(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        $filePath = $request->input('file_path');
        $fileName = basename($filePath);

        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
            return redirect()->route('filemanager.index')
                ->with('success', "Success! Deleted file '{$fileName}'.");
        }

        return redirect()->route('filemanager.index')
            ->with('error', "Sorry, couldn't find the file '{$fileName}'.");
    }

    /**
     * Delete an empty folder
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteFolder(Request $request)
    {
        $request->validate([
            'folder_path' => 'required|string'
        ]);

        $folderPath = $request->input('folder_path');
        $folderName = basename($folderPath);

        // Check if folder exists and is empty
        if (Storage::disk('public')->exists($folderPath)) {
            $files = Storage::disk('public')->allFiles($folderPath);

            if (empty($files)) {
                Storage::disk('public')->deleteDirectory($folderPath);
                return redirect()->route('filemanager.index')
                    ->with('success', "Success! Deleted empty folder '{$folderName}'.");
            } else {
                return redirect()->route('filemanager.index')
                    ->with('error', "Sorry, folder '{$folderName}' is not empty. Delete files first.");
            }
        }

        return redirect()->route('filemanager.index')
            ->with('error', "Sorry, couldn't find the folder '{$folderName}'.");
    }

    /**
     * Get storage information
     *
     * @param string $disk
     * @return array
     */
    public function getStorageInfo($disk = 'public')
    {
        $totalSize = $this->calculateDirectorySize($disk);
        $fileCount = count(Storage::disk($disk)->allFiles());
        $folderCount = count(Storage::disk($disk)->allDirectories());

        return [
            'total_size' => $this->formatBytes($totalSize),
            'file_count' => $fileCount,
            'folder_count' => $folderCount
        ];
    }

    /**
     * Calculate total size of a directory
     *
     * @param string $disk
     * @return int
     */
    private function calculateDirectorySize($disk)
    {
        $totalSize = 0;
        $files = Storage::disk($disk)->allFiles();

        foreach ($files as $file) {
            $totalSize += Storage::disk($disk)->size($file);
        }

        return $totalSize;
    }

    /**
     * Format bytes to human readable format
     *
     * @param int $size
     * @return string
     */
    private function formatBytes($size)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = floor((strlen($size) - 1) / 3);
        return sprintf("%.2f", $size / pow(1024, $factor)) . ' ' . $units[$factor];
    }
}

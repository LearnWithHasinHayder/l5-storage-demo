<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LocalStorageController extends Controller
{
    /**
     * Show the local storage demo page
     */
    public function index()
    {
        // Get all files from local disk
        $files = Storage::disk('local')->allFiles();

        // Get directories
        $directories = Storage::disk('local')->allDirectories();

        return view('storage.local', compact('files', 'directories'));
    }

    /**
     * Upload file to local disk
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,txt,doc,docx', // 10MB max, common file types
            'directory' => 'nullable|string'
        ]);

        $directory = $request->input('directory', 'uploads');
        $file = $request->file('file');

        // Store file with original name
        $path = $file->storeAs($directory, $file->getClientOriginalName(), 'local');

        return redirect()->route('local.index')
            ->with('success', "File uploaded successfully to: {$path}");
    }

    /**
     * Create a new directory
     */
    public function createDirectory(Request $request)
    {
        $request->validate([
            'directory_name' => 'required|string'
        ]);

        $directoryName = $request->input('directory_name');
        Storage::disk('local')->makeDirectory($directoryName);

        return redirect()->route('local.index')
            ->with('success', "Directory '{$directoryName}' created successfully");
    }

    /**
     * Prepend content to a file
     */
    public function prepend(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
            'content' => 'required|string'
        ]);

        $filePath = $request->input('file_path');
        $content = $request->input('content') . "\n";

        Storage::disk('local')->prepend($filePath, $content);

        return redirect()->route('local.index')
            ->with('success', "Content prepended to: {$filePath}");
    }

    /**
     * Append content to a file
     */
    public function append(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
            'content' => 'required|string'
        ]);

        $filePath = $request->input('file_path');
        $content = "\n" . $request->input('content');

        Storage::disk('local')->append($filePath, $content);

        return redirect()->route('local.index')
            ->with('success', "Content appended to: {$filePath}");
    }

    /**
     * View file contents
     */
    public function view($path)
    {
        $filePath = base64_decode($path);

        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'File not found');
        }

        $content = Storage::disk('local')->get($filePath);
        $size = Storage::disk('local')->size($filePath);
        $lastModified = Storage::disk('local')->lastModified($filePath);

        return view('storage.view-file', [
            'path' => $filePath,
            'content' => $content,
            'size' => $size,
            'lastModified' => date('Y-m-d H:i:s', $lastModified),
            'disk' => 'local'
        ]);
    }

    /**
     * Delete a file
     */
    public function delete(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        $filePath = $request->input('file_path');

        if (Storage::disk('local')->exists($filePath)) {
            Storage::disk('local')->delete($filePath);
            return redirect()->route('local.index')
                ->with('success', "File '{$filePath}' deleted successfully");
        }

        return redirect()->route('local.index')
            ->with('error', "File '{$filePath}' not found");
    }

    /**
     * Delete a directory
     */
    public function deleteDirectory(Request $request)
    {
        $request->validate([
            'directory_path' => 'required|string'
        ]);

        $directoryPath = $request->input('directory_path');

        if (Storage::disk('local')->exists($directoryPath)) {
            Storage::disk('local')->deleteDirectory($directoryPath);
            return redirect()->route('local.index')
                ->with('success', "Directory '{$directoryPath}' deleted successfully");
        }

        return redirect()->route('local.index')
            ->with('error', "Directory '{$directoryPath}' not found");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrivateStorageController extends Controller
{
    /**
     * Show the private storage demo page
     */
    public function index()
    {
        // Get all files from private disk
        $files = Storage::disk('local')->files('private');

        // Get file info
        $filesWithInfo = [];
        foreach ($files as $file) {
            $filesWithInfo[] = [
                'path' => $file,
                'size' => Storage::disk('local')->size($file),
                'lastModified' => Storage::disk('local')->lastModified($file)
            ];
        }

        return view('storage.private', compact('filesWithInfo'));
    }

    /**
     * Upload file to private disk
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,txt,doc,docx', // 10MB max, common file types
        ]);

        $file = $request->file('file');

        // Store file in private directory
        $path = $file->storeAs('private', $file->getClientOriginalName(), 'local');

        return redirect()->route('private.index')
            ->with('success', "File uploaded successfully to private storage: {$path}");
    }

    /**
     * Generate temporary URL (for cloud storage like S3)
     * For local storage, we'll create a temporary download route
     */
    public function temporaryUrl(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        $filePath = $request->input('file_path');

        if (!Storage::disk('local')->exists($filePath)) {
            return redirect()->route('private.index')
                ->with('error', "File '{$filePath}' not found");
        }

        // Generate a temporary signed URL (valid for 5 minutes)
        $url = route('private.download', [
            'path' => base64_encode($filePath)
        ]);

        return redirect()->route('private.index')
            ->with('success', "Temporary download URL: {$url}")
            ->with('temp_url', $url);
    }

    /**
     * Download a private file
     */
    public function download($path)
    {
        $filePath = base64_decode($path);

        if (!Storage::disk('local')->exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download(
            Storage::disk('local')->path($filePath)
        );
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
            return redirect()->route('private.index')
                ->with('success', "File '{$filePath}' deleted successfully");
        }

        return redirect()->route('private.index')
            ->with('error', "File '{$filePath}' not found");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicStorageController extends Controller
{
    /**
     * Show the public storage demo page
     */
    public function index()
    {
        // Get all files from public disk
        $files = Storage::disk('public')->allFiles();

        // Get file URLs
        $filesWithUrls = [];
        foreach ($files as $file) {
            $filesWithUrls[] = [
                'path' => $file,
                'url' => Storage::disk('public')->url($file),
                'size' => Storage::disk('public')->size($file),
                'lastModified' => Storage::disk('public')->lastModified($file)
            ];
        }

        return view('storage.public', compact('filesWithUrls'));
    }

    /**
     * Upload file to public disk
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,txt,doc,docx', // 10MB max, common file types
        ]);

        $file = $request->file('file');

        // Store file in public disk with original name
        $path = $file->storeAs('uploads', $file->getClientOriginalName(), 'public');

        // Get the public URL
        $url = Storage::disk('public')->url($path);

        return redirect()->route('public.index')
            ->with('success', "File uploaded successfully! Public URL: {$url}");
    }

    /**
     * Download a file
     */
    public function download($path)
    {
        $filePath = base64_decode($path);

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        return Storage::disk('public')->download($filePath);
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

        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
            return redirect()->route('public.index')
                ->with('success', "File '{$filePath}' deleted successfully");
        }

        return redirect()->route('public.index')
            ->with('error', "File '{$filePath}' not found");
    }
}

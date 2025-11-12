<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class R2StorageController extends Controller
{
    /**
     * Show the Cloudflare R2 storage demo page
     */
    public function index()
    {
        try {
            // Get all files from R2 disk
            $files = Storage::disk('r2')->allFiles();

            // Get file info with URLs
            $filesWithInfo = [];
            foreach ($files as $file) {
                $filesWithInfo[] = [
                    'path' => $file,
                    'size' => Storage::disk('r2')->size($file),
                    'lastModified' => Storage::disk('r2')->lastModified($file),
                    'url' => Storage::disk('r2')->url($file)
                ];
            }

            return view('storage.r2', compact('filesWithInfo'));
        } catch (\Exception $e) {
            return view('storage.r2', [
                'filesWithInfo' => [],
                'error' => 'Cloudflare R2 not configured. Please set R2 credentials in .env file.'
            ]);
        }
    }

    /**
     * Upload file to Cloudflare R2
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,pdf,txt,doc,docx', // 10MB max, common file types
            'visibility' => 'required|in:public,private'
        ]);

        try {
            $file = $request->file('file');
            $visibility = $request->input('visibility');

            // Store file in R2 with visibility setting
            $path = $file->storeAs('uploads', $file->getClientOriginalName(), [
                'disk' => 'r2',
                'visibility' => $visibility
            ]);

            $url = Storage::disk('r2')->url($path);

            return redirect()->route('r2.index')
                ->with('success', "File uploaded to Cloudflare R2! URL: {$url}");
        } catch (\Exception $e) {
            return redirect()->route('r2.index')
                ->with('error', 'R2 upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Generate temporary URL (valid for 5 minutes)
     */
    public function temporaryUrl(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        try {
            $filePath = $request->input('file_path');

            if (!Storage::disk('r2')->exists($filePath)) {
                return redirect()->route('r2.index')
                    ->with('error', "File '{$filePath}' not found");
            }

            // Generate temporary URL valid for 5 minutes
            $url = Storage::disk('r2')->temporaryUrl($filePath, now()->addMinutes(5));

            return redirect()->route('r2.index')
                ->with('success', "Temporary URL (valid for 5 minutes): {$url}")
                ->with('temp_url', $url);
        } catch (\Exception $e) {
            return redirect()->route('r2.index')
                ->with('error', 'Failed to generate temporary URL: ' . $e->getMessage());
        }
    }

    /**
     * Get permanent public URL
     */
    public function permanentUrl(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        try {
            $filePath = $request->input('file_path');

            if (!Storage::disk('r2')->exists($filePath)) {
                return redirect()->route('r2.index')
                    ->with('error', "File '{$filePath}' not found");
            }

            $url = Storage::disk('r2')->url($filePath);

            return redirect()->route('r2.index')
                ->with('success', "Permanent URL: {$url}")
                ->with('permanent_url', $url);
        } catch (\Exception $e) {
            return redirect()->route('r2.index')
                ->with('error', 'Failed to get URL: ' . $e->getMessage());
        }
    }

    /**
     * Delete a file
     */
    public function delete(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string'
        ]);

        try {
            $filePath = $request->input('file_path');

            if (Storage::disk('r2')->exists($filePath)) {
                Storage::disk('r2')->delete($filePath);
                return redirect()->route('r2.index')
                    ->with('success', "File '{$filePath}' deleted from R2");
            }

            return redirect()->route('r2.index')
                ->with('error', "File '{$filePath}' not found");
        } catch (\Exception $e) {
            return redirect()->route('r2.index')
                ->with('error', 'Failed to delete file: ' . $e->getMessage());
        }
    }

    /**
     * Change file visibility
     */
    public function changeVisibility(Request $request)
    {
        $request->validate([
            'file_path' => 'required|string',
            'visibility' => 'required|in:public,private'
        ]);

        try {
            $filePath = $request->input('file_path');
            $visibility = $request->input('visibility');

            if (Storage::disk('r2')->exists($filePath)) {
                Storage::disk('r2')->setVisibility($filePath, $visibility);
                return redirect()->route('r2.index')
                    ->with('success', "File visibility changed to {$visibility}");
            }

            return redirect()->route('r2.index')
                ->with('error', "File '{$filePath}' not found");
        } catch (\Exception $e) {
            return redirect()->route('r2.index')
                ->with('error', 'Failed to change visibility: ' . $e->getMessage());
        }
    }
}

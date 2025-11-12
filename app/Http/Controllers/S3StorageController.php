<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class S3StorageController extends Controller
{
    /**
     * Show the S3 storage demo page
     */
    public function index()
    {
        try {
            // Get all files from S3 disk
            $files = Storage::disk('s3')->allFiles();

            // Get file info with URLs
            $filesWithInfo = [];
            foreach ($files as $file) {
                $filesWithInfo[] = [
                    'path' => $file,
                    'size' => Storage::disk('s3')->size($file),
                    'lastModified' => Storage::disk('s3')->lastModified($file),
                    'url' => Storage::disk('s3')->url($file)
                ];
            }

            return view('storage.s3', compact('filesWithInfo'));
        } catch (\Exception $e) {
            return view('storage.s3', [
                'filesWithInfo' => [],
                'error' => 'S3 not configured. Please set AWS credentials in .env file.'
            ]);
        }
    }

    /**
     * Upload file to S3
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

            // Store file in S3 with visibility setting
            $path = $file->storeAs('uploads', $file->getClientOriginalName(), [
                'disk' => 's3',
                'visibility' => $visibility
            ]);

            $url = Storage::disk('s3')->url($path);

            return redirect()->route('s3.index')
                ->with('success', "File uploaded to S3! URL: {$url}");
        } catch (\Exception $e) {
            return redirect()->route('s3.index')
                ->with('error', 'S3 upload failed: ' . $e->getMessage());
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

            if (!Storage::disk('s3')->exists($filePath)) {
                return redirect()->route('s3.index')
                    ->with('error', "File '{$filePath}' not found");
            }

            // Generate temporary URL valid for 5 minutes
            $url = Storage::disk('s3')->temporaryUrl($filePath, now()->addMinutes(5));

            return redirect()->route('s3.index')
                ->with('success', "Temporary URL (valid for 5 minutes): {$url}")
                ->with('temp_url', $url);
        } catch (\Exception $e) {
            return redirect()->route('s3.index')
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

            if (!Storage::disk('s3')->exists($filePath)) {
                return redirect()->route('s3.index')
                    ->with('error', "File '{$filePath}' not found");
            }

            $url = Storage::disk('s3')->url($filePath);

            return redirect()->route('s3.index')
                ->with('success', "Permanent URL: {$url}")
                ->with('permanent_url', $url);
        } catch (\Exception $e) {
            return redirect()->route('s3.index')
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

            if (Storage::disk('s3')->exists($filePath)) {
                Storage::disk('s3')->delete($filePath);
                return redirect()->route('s3.index')
                    ->with('success', "File '{$filePath}' deleted from S3");
            }

            return redirect()->route('s3.index')
                ->with('error', "File '{$filePath}' not found");
        } catch (\Exception $e) {
            return redirect()->route('s3.index')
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

            if (Storage::disk('s3')->exists($filePath)) {
                Storage::disk('s3')->setVisibility($filePath, $visibility);
                return redirect()->route('s3.index')
                    ->with('success', "File visibility changed to {$visibility}");
            }

            return redirect()->route('s3.index')
                ->with('error', "File '{$filePath}' not found");
        } catch (\Exception $e) {
            return redirect()->route('s3.index')
                ->with('error', 'Failed to change visibility: ' . $e->getMessage());
        }
    }
}

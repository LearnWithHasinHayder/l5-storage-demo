@extends('layouts.app')

@section('title', 'Cloudflare R2 Storage Demo')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Cloudflare R2 Storage Demo</h2>

    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        <strong>Cloudflare R2:</strong> S3-compatible storage with zero egress fees. Configure your R2 credentials in the <code class="bg-red-200 px-2 py-1 rounded">.env</code> file.
    </div>

    <!-- Upload File -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Upload File to Cloudflare R2</h3>
        <form action="{{ route('r2.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">File</label>
                <input type="file" name="file" required class="w-full border rounded px-3 py-2">
                <small class="text-gray-500">Allowed types: JPG, PNG, GIF, PDF, TXT, DOC, DOCX (max 10MB)</small>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Visibility</label>
                <select name="visibility" required class="w-full border rounded px-3 py-2">
                    <option value="public">Public (accessible via URL)</option>
                    <option value="private">Private (requires signed URL)</option>
                </select>
            </div>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                Upload to R2
            </button>
        </form>
    </div>

    <!-- Files -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">R2 Files</h3>
        @if(isset($filesWithInfo) && count($filesWithInfo) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left">Path</th>
                            <th class="px-4 py-2 text-left">Size</th>
                            <th class="px-4 py-2 text-left">URL</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filesWithInfo as $file)
                            <tr class="border-b">
                                <td class="px-4 py-2">
                                    <span class="text-gray-700">☁️ {{ $file['path'] }}</span>
                                </td>
                                <td class="px-4 py-2 text-gray-600">
                                    {{ number_format($file['size'] / 1024, 2) }} KB
                                </td>
                                <td class="px-4 py-2">
                                    <a href="{{ $file['url'] }}" target="_blank"
                                       class="text-blue-600 hover:underline text-sm break-all">
                                        View URL
                                    </a>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-2 flex-wrap">
                                        <form action="{{ route('r2.temporary-url') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                                Temp URL
                                            </button>
                                        </form>
                                        <form action="{{ route('r2.permanent-url') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                                Permanent URL
                                            </button>
                                        </form>
                                        <form action="{{ route('r2.change-visibility') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                            <select name="visibility" class="border rounded px-2 py-1 text-sm">
                                                <option value="public">Public</option>
                                                <option value="private">Private</option>
                                            </select>
                                            <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-3 py-1 rounded text-sm">
                                                Set
                                            </button>
                                        </form>
                                        <form action="{{ route('r2.delete') }}" method="POST"
                                              onsubmit="return confirm('Delete this file from R2?')" class="inline">
                                            @csrf
                                            <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500">No R2 files found or R2 is not configured. Upload a file to get started!</p>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Public Storage Demo')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Public Storage Demo</h2>

    <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-6">
        <strong>Note:</strong> Public disk files are accessible via permanent URLs. Make sure to run:
        <code class="bg-blue-200 px-2 py-1 rounded">php artisan storage:link</code>
    </div>

    <!-- Upload File -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4">Upload File to Public Storage</h3>
        <form action="{{ route('public.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">File</label>
                <input type="file" name="file" required class="w-full border rounded px-3 py-2">
                <small class="text-gray-500">Allowed types: JPG, PNG, GIF, PDF, TXT, DOC, DOCX (max 10MB)</small>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Upload to Public Storage
            </button>
        </form>
    </div>

    <!-- Files -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Public Files</h3>
        @if(count($filesWithUrls) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left">Path</th>
                            <th class="px-4 py-2 text-left">Size</th>
                            <th class="px-4 py-2 text-left">Public URL</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filesWithUrls as $file)
                            <tr class="border-b">
                                <td class="px-4 py-2">
                                    <span class="text-gray-700">📄 {{ $file['path'] }}</span>
                                </td>
                                <td class="px-4 py-2 text-gray-600">
                                    {{ number_format($file['size'] / 1024, 2) }} KB
                                </td>
                                <td class="px-4 py-2">
                                    <a href="{{ $file['url'] }}" target="_blank"
                                       class="text-blue-600 hover:underline text-sm break-all">
                                        {{ $file['url'] }}
                                    </a>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('public.download', base64_encode($file['path'])) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            Download
                                        </a>
                                        <form action="{{ route('public.delete') }}" method="POST"
                                              onsubmit="return confirm('Delete this file?')" class="inline">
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
            <p class="text-gray-500">No public files found. Upload a file to get started!</p>
        @endif
    </div>
</div>
@endsection

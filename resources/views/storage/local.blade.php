@extends('layouts.app')

@section('title', 'Local Storage Demo')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Local Storage Demo</h2>

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Upload File -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Upload File</h3>
            <form action="{{ route('local.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">File</label>
                    <input type="file" name="file" required class="w-full border rounded px-3 py-2">
                    <small class="text-gray-500">Allowed types: JPG, PNG, GIF, PDF, TXT, DOC, DOCX (max 10MB)</small>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Directory (optional)</label>
                    <input type="text" name="directory" placeholder="uploads" class="w-full border rounded px-3 py-2">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                    Upload
                </button>
            </form>
        </div>

        <!-- Create Directory -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Create Directory</h3>
            <form action="{{ route('local.create-directory') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Directory Name</label>
                    <input type="text" name="directory_name" placeholder="my-folder" required class="w-full border rounded px-3 py-2">
                </div>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Create Directory
                </button>
            </form>
        </div>

        <!-- Prepend to File -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Prepend to File</h3>
            <form action="{{ route('local.prepend') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">File Path</label>
                    <input type="text" name="file_path" placeholder="uploads/file.txt" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Content to Prepend</label>
                    <textarea name="content" rows="3" required class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">
                    Prepend
                </button>
            </form>
        </div>

        <!-- Append to File -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Append to File</h3>
            <form action="{{ route('local.append') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">File Path</label>
                    <input type="text" name="file_path" placeholder="uploads/file.txt" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Content to Append</label>
                    <textarea name="content" rows="3" required class="w-full border rounded px-3 py-2"></textarea>
                </div>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded">
                    Append
                </button>
            </form>
        </div>
    </div>

    <!-- Directories -->
    <div class="mt-6 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Directories</h3>
        @if(count($directories) > 0)
            <div class="space-y-2">
                @foreach($directories as $directory)
                    <div class="flex justify-between items-center border-b py-2">
                        <span class="text-gray-700">📁 {{ $directory }}</span>
                        <form action="{{ route('local.delete-directory') }}" method="POST" onsubmit="return confirm('Delete this directory and all its contents?')">
                            @csrf
                            <input type="hidden" name="directory_path" value="{{ $directory }}">
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">No directories found.</p>
        @endif
    </div>

    <!-- Files -->
    <div class="mt-6 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">Files</h3>
        @if(count($files) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 text-left">Path</th>
                            <th class="px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($files as $file)
                            <tr class="border-b">
                                <td class="px-4 py-2">
                                    <span class="text-gray-700">📄 {{ $file }}</span>
                                </td>
                                <td class="px-4 py-2">
                                    <div class="flex gap-2">
                                        <a href="{{ route('local.view', base64_encode($file)) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            View
                                        </a>
                                        <form action="{{ route('local.delete') }}" method="POST"
                                              onsubmit="return confirm('Delete this file?')" class="inline">
                                            @csrf
                                            <input type="hidden" name="file_path" value="{{ $file }}">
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
            <p class="text-gray-500">No files found. Upload a file to get started!</p>
        @endif
    </div>
</div>
@endsection

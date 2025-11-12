@extends('layouts.app')

@section('title', 'Simple File Manager - Beginner Friendly')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-3xl font-bold mb-2 text-blue-600">📁 Simple File Manager</h2>
        <p class="text-gray-600">
            Welcome! This is a beginner-friendly file manager to help you learn Laravel file operations.
            You can upload files, create folders, view contents, and delete files with ease.
        </p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <strong>Success!</strong> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Error!</strong> {{ session('error') }}
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- File Upload Section -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4 text-green-600">📤 Upload Files</h3>

            <form action="{{ route('filemanager.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="folder" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload to Folder (optional):
                    </label>
                    <input
                        type="text"
                        name="folder"
                        id="folder"
                        placeholder="my-folder"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >
                    <small class="text-gray-500">Leave empty for root directory</small>
                </div>

                <div class="mb-4">
                    <label for="files" class="block text-sm font-medium text-gray-700 mb-2">
                        Choose Files:
                    </label>
                    <input
                        type="file"
                        name="files[]"
                        id="files"
                        multiple
                        accept=".jpg,.jpeg,.png,.gif,.pdf,.txt,.doc,.docx"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    <small class="text-gray-500">Maximum 5 files at once (5MB each max)</small>
                </div>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-200"
                >
                    Upload Files
                </button>
            </form>
        </div>

        <!-- Create Folder Section -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4 text-blue-600">📁 Create Folder</h3>

            <form action="{{ route('filemanager.create-folder') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="folder_name" class="block text-sm font-medium text-gray-700 mb-2">
                        Folder Name:
                    </label>
                    <input
                        type="text"
                        name="folder_name"
                        id="folder_name"
                        placeholder="my-new-folder"
                        pattern="[a-zA-Z0-9\-_]+"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required
                    >
                    <small class="text-gray-500">Only letters, numbers, hyphens, and underscores</small>
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition duration-200"
                >
                    Create Folder
                </button>
            </form>
        </div>

        <!-- Storage Info Section -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold mb-4 text-purple-600">💾 Storage Info</h3>

            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Files:</span>
                    <span class="font-semibold">{{ count($files) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Folders:</span>
                    <span class="font-semibold">{{ count($directories) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Used Space:</span>
                    <span class="font-semibold">{{ $totalSpace }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Storage Location:</span>
                    <span class="font-semibold text-xs">storage/app/public</span>
                </div>
            </div>

            <div class="mt-4 p-3 bg-gray-100 rounded">
                <p class="text-sm text-gray-600">
                    💡 <strong>Tip:</strong> All uploaded files are stored in the <code>storage/app/public</code> directory,
                    which you can access via the <code>public</code> storage disk in Laravel.
                </p>
            </div>
        </div>
    </div>

    <!-- Files and Folders List -->
    <div class="mt-6 bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">📂 Your Files & Folders</h3>
        </div>

        <div class="p-6">
            @if(count($files) > 0 || count($directories) > 0)
                <!-- Headers -->
                <div class="grid grid-cols-12 gap-4 font-semibold text-gray-700 border-b pb-2 mb-4">
                    <div class="col-span-4">Name</div>
                    <div class="col-span-2">Type</div>
                    <div class="col-span-2">Size</div>
                    <div class="col-span-2">Modified</div>
                    <div class="col-span-2">Actions</div>
                </div>

                <!-- Folders -->
                @foreach($directories as $directory)
                <div class="grid grid-cols-12 gap-4 items-center py-2 border-b border-gray-100 hover:bg-gray-50">
                    <div class="col-span-4 flex items-center">
                        <span class="text-blue-500 mr-2">📁</span>
                        <span class="font-medium">{{ $directory['name'] }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Folder</span>
                    </div>
                    <div class="col-span-2 text-gray-500">-</div>
                    <div class="col-span-2 text-gray-500">-</div>
                    <div class="col-span-2">
                        <form action="{{ route('filemanager.delete-folder') }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this empty folder?')">
                            @csrf
                            <input type="hidden" name="folder_path" value="{{ $directory['path'] }}">
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach

                <!-- Files -->
                @foreach($files as $file)
                <div class="grid grid-cols-12 gap-4 items-center py-2 border-b border-gray-100 hover:bg-gray-50">
                    <div class="col-span-4 flex items-center">
                        <span class="text-gray-500 mr-2">📄</span>
                        <span class="font-medium">{{ $file['name'] }}</span>
                    </div>
                    <div class="col-span-2">
                        <span class="inline-block px-2 py-1 bg-gray-100 text-gray-800 rounded text-xs">
                            {{ strtoupper(pathinfo($file['name'], PATHINFO_EXTENSION)) }}
                        </span>
                    </div>
                    <div class="col-span-2 text-gray-600">{{ $file['size'] > 1024 ? round($file['size']/1024, 1) . ' KB' : $file['size'] . ' B' }}</div>
                    <div class="col-span-2 text-gray-500">{{ date('M d, Y', $file['modified']) }}</div>
                    <div class="col-span-2 space-x-2">
                        @if(in_array(strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)), ['txt', 'md', 'json', 'xml', 'log']))
                            <a href="{{ route('filemanager.view', base64_encode($file['path'])) }}"
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                View
                            </a>
                        @endif
                        <form action="{{ route('filemanager.delete-file') }}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this file?')">
                            @csrf
                            <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-8">
                    <div class="text-gray-400 text-6xl mb-4">📭</div>
                    <p class="text-gray-500 text-lg">No files or folders yet!</p>
                    <p class="text-gray-400">Upload some files or create a folder to get started.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Learning Notes -->
    <div class="mt-6 bg-blue-50 rounded-lg p-6">
        <h3 class="text-lg font-bold text-blue-800 mb-3">🎓 Learning Notes for Beginners</h3>
        <div class="text-blue-700 space-y-2">
            <p>• <strong>File Upload:</strong> Laravel's <code>$request->file()</code> method handles uploaded files</p>
            <p>• <strong>Storage::disk('public'):</strong> Access to the public storage disk defined in config/filesystems.php</p>
            <p>• <strong>File Operations:</strong> Storage::exists(), Storage::get(), Storage::size(), Storage::delete()</p>
            <p>• <strong>Security:</strong> Always validate file uploads and check if files exist before operations</p>
        </div>
    </div>
</div>
@endsection

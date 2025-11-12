@extends('layouts.app')

@section('title', "View File: {{ $filename }}")

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-blue-600 mb-2">📖 View File</h2>
                <p class="text-gray-600">
                    This is the content of <strong>{{ $filename }}</strong>.
                    You can read the content below and use the navigation buttons to go back or manage the file.
                </p>
            </div>
            <div class="text-6xl">📄</div>
        </div>
    </div>

    <!-- File Information -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">📊 File Information</h3>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <strong class="text-gray-700">📁 File Name:</strong>
                    <p class="text-gray-600 font-mono bg-gray-100 px-3 py-2 rounded">{{ $filename }}</p>
                </div>
                <div>
                    <strong class="text-gray-700">🗂️ File Path:</strong>
                    <p class="text-gray-600 font-mono text-sm bg-gray-100 px-3 py-2 rounded">{{ $path }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div>
                    <strong class="text-gray-700">💾 File Size:</strong>
                    <p class="text-gray-600">
                        @if($size > 1024)
                            {{ number_format($size / 1024, 2) }} KB ({{ number_format($size) }} bytes)
                        @else
                            {{ $size }} bytes
                        @endif
                    </p>
                </div>
                <div>
                    <strong class="text-gray-700">📍 Storage Location:</strong>
                    <p class="text-gray-600">storage/app/public/</p>
                </div>
            </div>
        </div>
    </div>

    <!-- File Content -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">📝 File Contents</h3>

        @if(strlen($content) > 50000)
            <!-- Large File Warning -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <div class="flex items-center">
                    <div class="text-yellow-600 mr-2">⚠️</div>
                    <p class="text-yellow-800">
                        <strong>Large File Detected!</strong>
                        This file is quite large ({{ number_format(strlen($content)) }} characters).
                        Only the first 50,000 characters are shown below.
                    </p>
                </div>
            </div>

            <div class="bg-gray-900 text-green-400 p-6 rounded-lg overflow-x-auto">
                <pre class="text-sm"><code>{{ Str::limit($content, 50000) }}</code></pre>
            </div>
        @else
            <div class="bg-gray-900 text-green-400 p-6 rounded-lg overflow-x-auto">
                <pre class="text-sm"><code>{{ $content }}</code></pre>
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4 text-gray-800">🔧 Actions</h3>
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('filemanager.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200">
                ← Back to File Manager
            </a>

            <button onclick="window.print()"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200">
                🖨️ Print
            </button>

            <button onclick="selectAll()"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg font-medium transition duration-200">
                📋 Select All Text
            </button>
        </div>
    </div>

    <!-- Learning Notes -->
    <div class="mt-6 bg-blue-50 rounded-lg p-6">
        <h3 class="text-lg font-bold text-blue-800 mb-3">🎓 What You're Learning</h3>
        <div class="text-blue-700 space-y-2">
            <p>• <strong>Reading Files:</strong> Laravel's <code>Storage::get()</code> method reads file contents</p>
            <p>• <strong>File Paths:</strong> All files are stored with full paths in the storage system</p>
            <p>• <strong>Security:</strong> Always check if files exist before reading them with <code>Storage::exists()</code></p>
            <p>• <strong>Text vs Binary:</strong> This viewer works best with text files (.txt, .md, .json, etc.)</p>
        </div>
    </div>
</div>

<script>
function selectAll() {
    const content = document.querySelector('pre code');
    const range = document.createRange();
    range.selectNode(content);

    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);

    // Show a simple notification
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 px-6 py-3 bg-green-500 text-white rounded-lg shadow-lg z-50';
    notification.textContent = '✅ Text selected! Press Ctrl+C to copy.';

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}
</script>

<style>
    @media print {
        .bg-blue-50, .bg-white {
            background: white !important;
        }
        .text-blue-600, .text-blue-800 {
            color: black !important;
        }
        pre {
            background: #f9f9f9 !important;
            color: black !important;
        }
    }
</style>
@endsection

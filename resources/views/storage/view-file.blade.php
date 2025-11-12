@extends('layouts.app')

@section('title', 'View File')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">View File: {{ $path }}</h2>

    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <strong class="text-gray-700">File Path:</strong>
                <p class="text-gray-600">{{ $path }}</p>
            </div>
            <div>
                <strong class="text-gray-700">Size:</strong>
                <p class="text-gray-600">{{ number_format($size / 1024, 2) }} KB</p>
            </div>
            <div>
                <strong class="text-gray-700">Last Modified:</strong>
                <p class="text-gray-600">{{ $lastModified }}</p>
            </div>
            <div>
                <strong class="text-gray-700">Disk:</strong>
                <p class="text-gray-600">{{ $disk }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-4">File Contents</h3>
        <pre class="bg-gray-100 p-4 rounded overflow-x-auto"><code>{{ $content }}</code></pre>
    </div>

    <div class="mt-6">
        <a href="javascript:history.back()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            ← Back
        </a>
    </div>
</div>
@endsection

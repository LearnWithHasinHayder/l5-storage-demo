@extends('layouts.app')

@section('title', 'Laravel Storage Demo - Home')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold mb-6 text-center">Laravel Storage System Demonstration</h2>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Local Storage -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-blue-600">Local Storage</h3>
            <p class="text-gray-600 mb-4">
                Demonstrates local file system operations including:
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>File uploads</li>
                <li>Directory traversing</li>
                <li>Prepending/Appending to files</li>
                <li>File deletion</li>
            </ul>
            <a href="{{ route('local.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded block text-center">
                View Demo
            </a>
        </div>

        <!-- Public Storage -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-green-600">Public Storage</h3>
            <p class="text-gray-600 mb-4">
                Public disk with permanent URLs for publicly accessible files.
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>Public file uploads</li>
                <li>Permanent public URLs</li>
                <li>Direct downloads</li>
            </ul>
            <a href="{{ route('public.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded block text-center">
                View Demo
            </a>
        </div>

        <!-- Private Storage -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-purple-600">Private Storage</h3>
            <p class="text-gray-600 mb-4">
                Private file storage with controlled access.
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>Private file uploads</li>
                <li>Controlled downloads</li>
                <li>Temporary URLs</li>
            </ul>
            <a href="{{ route('private.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded block text-center">
                View Demo
            </a>
        </div>

        <!-- S3 Storage -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-orange-600">Amazon S3</h3>
            <p class="text-gray-600 mb-4">
                Cloud storage with Amazon S3.
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>S3 uploads</li>
                <li>Temporary signed URLs</li>
                <li>Public/Private visibility</li>
            </ul>
            <a href="{{ route('s3.index') }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded block text-center">
                View Demo
            </a>
        </div>

        <!-- R2 Storage -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-red-600">Cloudflare R2</h3>
            <p class="text-gray-600 mb-4">
                S3-compatible storage with Cloudflare R2 (no egress fees).
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>R2 uploads</li>
                <li>S3-compatible API</li>
                <li>Cost-effective storage</li>
            </ul>
            <a href="{{ route('r2.index') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded block text-center">
                View Demo
            </a>
        </div>

        <!-- Documentation -->
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <h3 class="text-xl font-bold mb-3 text-gray-700">📚 Documentation</h3>
            <p class="text-gray-600 mb-4">
                Official Laravel Storage documentation.
            </p>
            <ul class="text-sm text-gray-600 mb-4 list-disc list-inside">
                <li>Complete API reference</li>
                <li>Configuration guide</li>
                <li>Best practices</li>
            </ul>
            <a href="https://laravel.com/docs/12.x/filesystem" target="_blank" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded block text-center">
                View Docs
            </a>
        </div>
    </div>

    <div class="mt-8 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-bold mb-3">⚙️ Configuration Required</h3>
        <p class="text-gray-600 mb-3">
            To use cloud storage (S3 and R2), add these credentials to your <code class="bg-gray-200 px-2 py-1 rounded">.env</code> file:
        </p>

        <div class="bg-gray-800 text-green-400 p-4 rounded font-mono text-sm overflow-x-auto">
            <div class="mb-4">
                <div class="text-gray-400 mb-1"># For Amazon S3</div>
                AWS_ACCESS_KEY_ID=your-access-key<br>
                AWS_SECRET_ACCESS_KEY=your-secret-key<br>
                AWS_DEFAULT_REGION=us-east-1<br>
                AWS_BUCKET=your-bucket-name
            </div>

            <div>
                <div class="text-gray-400 mb-1"># For Cloudflare R2 (add these in addition to the above)</div>
                R2_ACCESS_KEY_ID=your-r2-access-key<br>
                R2_SECRET_ACCESS_KEY=your-r2-secret-key<br>
                R2_BUCKET=your-r2-bucket-name<br>
                R2_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com<br>
                R2_URL=https://your-public-r2-domain.com
            </div>
        </div>
    </div>
</div>
@endsection

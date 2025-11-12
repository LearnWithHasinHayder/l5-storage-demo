<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Storage Demo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4 shadow-lg">
        <div class="container mx-auto">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Laravel Storage Demo</h1>
                <a href="{{ route('storage.index') }}" class="bg-blue-800 hover:bg-blue-900 px-4 py-2 rounded">Home</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto mt-6 px-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if(isset($error))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $error }}
            </div>
        @endif

        @if(session('temp_url'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <strong>Temporary URL:</strong><br>
                <a href="{{ session('temp_url') }}" target="_blank" class="underline break-all">{{ session('temp_url') }}</a>
            </div>
        @endif

        @if(session('permanent_url'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                <strong>Permanent URL:</strong><br>
                <a href="{{ session('permanent_url') }}" target="_blank" class="underline break-all">{{ session('permanent_url') }}</a>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>

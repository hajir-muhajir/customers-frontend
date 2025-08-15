<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacts Frontend</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-900">
    <nav class="bg-white shadow sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('customers.index') }}" class="font-semibold">Customers</a>
            <a href="{{ route('customers.create') }}" class="px-3 py-1.5 rounded bg-blue-500 text-white">Create</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
        <div class="mb-4 rounded border border-green-200 bg-green-50 text-green-800 px-4 py-2">{{ session('success') }}
        </div>
        @endif
        @if ($errors->any())
        <div class="mb-4 rounded border border-red-200 bg-red-50 text-red-800 px-4 py-2">
            <ul class="list-disc ml-6">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>
</body>

</html>
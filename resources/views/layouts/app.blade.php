<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Fingerprint</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- Sidebar -->
@include('layouts.sidebar')

<!-- Main Wrapper -->
<div class="md:ml-64 min-h-screen flex flex-col">

    <!-- Topbar -->
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center sticky top-0 z-10">
        <h1 class="text-lg font-semibold text-gray-700">
            @yield('title', 'Dashboard')
        </h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">Admin</span>
            <a href="#" class="text-sm text-red-500 hover:underline">Logout</a>
        </div>
    </header>

    <!-- Content (Scrollable) -->
    <main class="flex-1 p-6 overflow-y-auto">
        @yield('content')
    </main>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Portal Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-gray-100 text-gray-800">
<div class="flex min-h-screen flex-col md:flex-row">

    <aside class="md:w-52 bg-gray-800 text-gray-200 text-sm">
        <div class="px-4 py-4 font-semibold border-b border-gray-700">Panel Admin</div>
        <nav class="flex md:block overflow-x-auto">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="block px-4 py-2.5 hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">Kategori</a>
            <a href="{{ route('admin.news.index') }}" class="block px-4 py-2.5 hover:bg-gray-700 {{ request()->routeIs('admin.news.*') ? 'bg-gray-700' : '' }}">Berita</a>
                        <a href="{{ route('home') }}" target="_blank" class="block px-4 py-2.5 hover:bg-gray-700">Lihat Situs</a>
        </nav>
        <div class="px-4 py-3 border-t border-gray-700 md:mt-4">
            <div class="text-xs text-gray-400 mb-2 truncate">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left text-red-300 hover:text-red-200">Logout</button>
            </form>
        </div>
    </aside>

    <main class="flex-1 p-4 md:p-6">
        @if (session('success'))
            <div class="mb-4 border border-green-400 bg-green-50 text-green-800 px-4 py-2 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
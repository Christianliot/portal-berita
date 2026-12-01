<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Berita')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-white text-gray-900">

    <div class="border-b text-xs text-gray-600">
        <div class="max-w-5xl mx-auto px-4 py-1.5 flex justify-between">
            <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">Admin</a>
        </div>
    </div>

    <header class="max-w-5xl mx-auto px-4 py-5">
        <a href="{{ route('home') }}" class="font-serif text-3xl font-bold tracking-tight">Portal Berita</a>
    </header>

    <nav class="border-y border-gray-900">
        <div class="max-w-5xl mx-auto px-4 flex gap-6 overflow-x-auto text-sm font-medium">
            <a href="{{ route('home') }}"
               class="py-2.5 whitespace-nowrap hover:text-red-700 {{ request()->routeIs('home') ? 'text-red-700' : '' }}">Beranda</a>
            @foreach (\App\Models\Category::orderBy('name')->get() as $cat)
                <a href="{{ route('category.show', $cat) }}"
                   class="py-2.5 whitespace-nowrap hover:text-red-700 {{ request()->is('kategori/' . $cat->slug) ? 'text-red-700' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="border-t mt-10 py-5 text-center text-xs text-gray-500">
        Portal Berita &middot; Tugas Praktikum Framework Programming
    </footer>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Portal Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-gray-100 text-gray-800">
<div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-sm">

        <div class="text-center mb-6">
            <h1 class="text-xl font-semibold">Portal Berita</h1>
            <p class="text-sm text-gray-500">Masuk ke panel admin</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="bg-white border border-gray-200 p-6 space-y-4" x-data="{ show: false }">
            @csrf

            @if (session('success'))
                <div class="border border-green-400 bg-green-50 text-green-800 px-3 py-2 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="w-full border px-3 py-2 text-sm focus:outline-none focus:border-gray-800 {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300' }}">
                @error('email')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm mb-1">Password</label>
                <div class="relative">
                    <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                           class="w-full border px-3 py-2 pr-16 text-sm focus:outline-none focus:border-gray-800 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300' }}">
                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 text-xs text-gray-500 hover:text-gray-800" x-text="show ? 'Sembunyi' : 'Lihat'"></button>
                </div>
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Ingat saya
            </label>

            <button type="submit" class="w-full bg-gray-800 hover:bg-gray-700 text-white text-sm py-2">Masuk</button>
        </form>

        <p class="text-center mt-4 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-800">&larr; Kembali ke situs</a>
        </p>
    </div>
</div>
</body>
</html>
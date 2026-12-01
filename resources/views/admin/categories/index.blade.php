@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div x-data="{ open: false, url: '', name: '' }">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Daftar Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">+ Tambah Kategori</a>
    </div>

    <div class="bg-white border overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3">#</th><th>Nama</th><th>Slug</th><th>Jumlah Berita</th><th class="text-right pr-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b">
                        <td class="p-3">{{ $categories->firstItem() + $loop->index }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->slug }}</td>
                        <td>{{ $category->news_count }}</td>
                        <td class="text-right pr-3 space-x-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-gray-900 font-medium hover:underline">Edit</a>
                            <button type="button" class="text-red-600 hover:underline"
                                @click="open = true; url = @js(route('admin.categories.destroy', $category)); name = @js($category->name)">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>

    @include('partials.delete-modal')
</div>
@endsection
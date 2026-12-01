@extends('layouts.admin')
@section('title', 'Berita')

@section('content')
<div x-data="{ open: false, url: '', name: '' }">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Daftar Berita</h1>
        <a href="{{ route('admin.news.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">+ Tambah Berita</a>
    </div>

    <div class="bg-white border overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b bg-gray-50 text-gray-500">
                <tr>
                    <th class="p-3">Gambar</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Slider</th><th class="text-right pr-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($newsList as $item)
                    <tr class="border-b">
                        <td class="p-3">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" class="w-20 h-12 object-cover rounded" alt="">
                            @else
                                <div class="w-20 h-12 bg-gray-200 rounded"></div>
                            @endif
                        </td>
                        <td class="max-w-xs">{{ $item->title }}</td>
                        <td>{{ $item->category->name }}</td>
                        <td>
                            <span class="px-2 py-1 rounded text-xs {{ $item->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->is_slider ? 'Ya' : '-' }}</td>
                        <td class="text-right pr-3 space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.news.edit', $item) }}" class="text-gray-900 font-medium hover:underline">Edit</a>
                            <button type="button" class="text-red-600 hover:underline"
                                @click="open = true; url = @js(route('admin.news.destroy', $item)); name = @js($item->title)">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $newsList->links() }}</div>

    @include('partials.delete-modal')
</div>
@endsection
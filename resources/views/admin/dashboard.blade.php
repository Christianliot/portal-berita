@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        @foreach ($stats as $label => $value)
            <div class="bg-white border p-4">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="text-3xl font-bold mt-1">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <div class="bg-white border p-4">
        <h2 class="font-semibold mb-3">5 Berita Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b text-gray-500">
                    <tr><th class="py-2">Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr>
                </thead>
                <tbody>
                    @foreach ($latest as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item->title }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
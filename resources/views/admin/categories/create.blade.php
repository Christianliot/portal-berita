@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Tambah Kategori</h1>
    <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white border p-6 max-w-xl space-y-4">
        @csrf
        @include('admin.categories._form')
        <div class="flex gap-2">
            <button class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Simpan</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded border">Batal</a>
        </div>
    </form>
@endsection
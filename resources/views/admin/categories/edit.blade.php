@extends('layouts.admin')
@section('title', 'Edit Kategori')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Kategori</h1>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="bg-white border p-6 max-w-xl space-y-4">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <div class="flex gap-2">
            <button class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded border">Batal</a>
        </div>
    </form>
@endsection
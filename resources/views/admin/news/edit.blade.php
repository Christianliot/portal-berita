@extends('layouts.admin')
@section('title', 'Edit Berita')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Berita</h1>
    <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data"
          class="bg-white border p-6 max-w-3xl space-y-4">
        @csrf
        @method('PUT')
        @include('admin.news._form')
        <div class="flex gap-2">
            <button class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900">Perbarui</button>
            <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded border">Batal</a>
        </div>
    </form>
@endsection
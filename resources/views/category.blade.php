@extends('layouts.app')
@section('title', 'Kategori ' . $category->name . ' - Portal Berita')

@section('content')
    <div class="max-w-3xl">
        <h1 class="font-serif text-2xl font-bold border-b-2 border-gray-900 pb-1">{{ $category->name }}</h1>

        @forelse ($newsList as $item)
            @include('partials.news-card', ['item' => $item])
        @empty
            <p class="py-6 text-gray-500">Belum ada berita di kategori ini.</p>
        @endforelse

        <div class="mt-6">{{ $newsList->links() }}</div>
    </div>
@endsection
@extends('layouts.app')
@section('title', $news->title . ' - Portal Berita')

@section('content')
    <article class="max-w-3xl mx-auto">
        <p class="text-sm text-gray-500">
            <a href="{{ route('home') }}" class="hover:underline">Beranda</a> /
            <a href="{{ route('category.show', $news->category) }}" class="hover:underline">{{ $news->category->name }}</a>
        </p>

        <h1 class="font-serif text-3xl font-bold leading-tight mt-2">{{ $news->title }}</h1>
        <p class="text-sm text-gray-500 mt-2">{{ $news->created_at->locale('id')->translatedFormat('l, d F Y') }}</p>

        @if ($news->image_url)
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full mt-4">
        @endif

        <div class="mt-5 text-lg leading-relaxed whitespace-pre-line">{{ $news->content }}</div>
    </article>

    @if ($related->count())
        <div class="max-w-3xl mx-auto mt-10">
            <h2 class="font-serif text-xl font-bold border-b-2 border-gray-900 pb-1">Berita Terkait</h2>
            @foreach ($related as $item)
                @include('partials.news-card', ['item' => $item])
            @endforeach
        </div>
    @endif
@endsection
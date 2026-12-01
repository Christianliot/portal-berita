@extends('layouts.app')
@section('title', 'Beranda - Portal Berita')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2">
        @if ($sliders->count())
            <div class="relative overflow-hidden h-56 sm:h-80 bg-gray-800 mb-6"
                 x-data="{
                    active: 0,
                    total: {{ $sliders->count() }},
                    timer: null,
                    next() { this.active = (this.active + 1) % this.total },
                    prev() { this.active = (this.active - 1 + this.total) % this.total },
                    start() { this.timer = setInterval(() => this.next(), 3000) }, // INTERVAL SLIDER: 3000 ms = 3 detik
                    stop() { clearInterval(this.timer) }
                 }"
                 x-init="start()" @mouseenter="stop()" @mouseleave="start()">

                @foreach ($sliders as $i => $s)
                    <a href="{{ route('news.show', $s) }}" x-show="active === {{ $i }}"
                       x-transition.opacity.duration.400ms class="absolute inset-0">
                        @if ($s->image_url)
                            <img src="{{ $s->image_url }}" alt="{{ $s->title }}" class="w-full h-full object-cover">
                        @endif
                        <div class="absolute bottom-0 inset-x-0 bg-black/70 text-white px-4 py-3">
                            <span class="text-xs uppercase font-semibold text-red-300">{{ $s->category->name }}</span>
                            <h2 class="font-serif text-lg sm:text-2xl font-bold leading-snug">{{ $s->title }}</h2>
                        </div>
                    </a>
                @endforeach

                <button @click="prev()" class="absolute left-0 top-1/2 -translate-y-1/2 bg-black/60 text-white text-2xl px-3 py-2">&lsaquo;</button>
                <button @click="next()" class="absolute right-0 top-1/2 -translate-y-1/2 bg-black/60 text-white text-2xl px-3 py-2">&rsaquo;</button>

                <div class="absolute top-3 right-3 flex gap-1.5">
                    @foreach ($sliders as $i => $s)
                        <button @click="active = {{ $i }}"
                                :class="active === {{ $i }} ? 'bg-white' : 'bg-white/50'"
                                class="w-2.5 h-2.5"></button>
                    @endforeach
                </div>
            </div>
        @endif

        <h2 class="font-serif text-xl font-bold border-b-2 border-gray-900 pb-1">Berita Terbaru</h2>
        @foreach ($latest as $item)
            @include('partials.news-card', ['item' => $item])
        @endforeach

        <div class="mt-6">{{ $latest->links() }}</div>
    </div>

    <aside>
        <h2 class="font-serif text-xl font-bold border-b-2 border-gray-900 pb-1">Kategori</h2>
        <ul class="text-sm">
            @foreach (\App\Models\Category::orderBy('name')->get() as $cat)
                <li class="border-b">
                    <a href="{{ route('category.show', $cat) }}" class="block py-2 hover:text-red-700">{{ $cat->name }}</a>
                </li>
            @endforeach
        </ul>
    </aside>

</div>
@endsection
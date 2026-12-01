<article class="flex gap-4 py-4 border-b">
    <a href="{{ route('news.show', $item) }}" class="shrink-0 w-28 sm:w-44">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-20 sm:h-28 object-cover">
        @else
            <div class="w-full h-20 sm:h-28 bg-gray-200"></div>
        @endif
    </a>
    <div class="min-w-0">
        <a href="{{ route('category.show', $item->category) }}"
           class="text-xs font-semibold uppercase text-red-700 hover:underline">{{ $item->category->name }}</a>
        <h3 class="font-serif text-lg font-bold leading-snug mt-0.5">
            <a href="{{ route('news.show', $item) }}" class="hover:underline">{{ $item->title }}</a>
        </h3>
        <p class="hidden sm:block text-sm text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($item->content, 110) }}</p>
        <p class="text-xs text-gray-500 mt-1">{{ $item->created_at->locale('id')->translatedFormat('d F Y') }}</p>
    </div>
</article>
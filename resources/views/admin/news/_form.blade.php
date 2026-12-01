<div>
    <label class="block text-sm font-medium mb-1">Kategori</label>
    <select name="category_id" class="w-full border rounded px-3 py-2">
        <option value="">-- Pilih kategori --</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(old('category_id', $news->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    @error('category_id')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $news->title ?? '') }}" class="w-full border rounded px-3 py-2">
    @error('title')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">Isi Berita</label>
    <textarea name="content" rows="8" class="w-full border rounded px-3 py-2">{{ old('content', $news->content ?? '') }}</textarea>
    @error('content')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">Gambar (jpg/png/webp, maks 2 MB)</label>
    @if (!empty($news->image_url))
        <img src="{{ $news->image_url }}" class="w-48 rounded mb-2" alt="Gambar saat ini">
    @endif
    <input type="file" name="image" class="w-full border rounded px-3 py-2 bg-white">
    @error('image')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="block text-sm font-medium mb-1">Status</label>
    <select name="status" class="w-full border rounded px-3 py-2">
        <option value="draft" @selected(old('status', $news->status ?? 'draft') === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $news->status ?? '') === 'published')>Published</option>
    </select>
    @error('status')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
</div>

<div>
    <label class="inline-flex items-center gap-2">
        <input type="checkbox" name="is_slider" value="1" @checked(old('is_slider', $news->is_slider ?? false))>
        <span class="text-sm">Tampilkan di slider beranda</span>
    </label>
</div>
<div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div @click.outside="open = false" class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
        <h3 class="text-lg font-semibold text-red-600">Konfirmasi Hapus</h3>
        <p class="mt-2 text-gray-600">
            Anda yakin ingin menghapus "<span class="font-semibold" x-text="name"></span>"?
            Tindakan ini tidak dapat dibatalkan.
        </p>
        <form :action="url" method="POST" class="mt-6 flex justify-end gap-2">
            @csrf
            @method('DELETE')
            <button type="button" @click="open = false" class="px-4 py-2 rounded border">Batal</button>
            <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white hover:bg-red-700">Ya, Hapus</button>
        </form>
    </div>
</div>
<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <a href="{{ route('books.index') }}" class="text-sm underline mb-4 inline-block">← Kembali ke Daftar Buku</a>
        <h1 class="text-2xl font-bold mb-6">Detail Buku</h1>

        <!-- Detail Buku (Grid 2 Kolom) -->
        <div class="grid grid-cols-2 gap-6 bg-white p-6 rounded-lg shadow mb-6">
            <div>
                <p class="font-semibold">Judul</p>
                <p>{{ $book->title }}</p>
            </div>
            <div>
                <p class="font-semibold">ISBN</p>
                <p>{{ $book->isbn }}</p>
            </div>
            <div>
                <p class="font-semibold">Publisher</p>
                <p>{{ $book->publisher->name }}</p>
            </div>
            <div>
                <p class="font-semibold">Category</p>
                <p>{{ $book->category->name }}</p>
            </div>
        </div>

        <!-- Daftar Item Buku -->
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Daftar Item</h2>
                <button onclick="document.getElementById('addItemModal').showModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow">+ Tambah Item</button>
            </div>
            <ul class="divide-y">
                @foreach($book->items as $item)
                    <li class="flex justify-between items-center py-2">
                        <span>{{ $item->code }} ({{ $item->status }})</span>
                        <form action="{{ route('book-items.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- Modal Tambah Item -->
    <dialog id="addItemModal" class="rounded-lg p-6 w-[400px]">
        <h3 class="text-lg font-semibold mb-4">Tambah Item Buku</h3>
        <form method="POST" action="{{ route('book-items.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">

            <div>
                <label class="block mb-1">Kode Item</label>
                <input name="code" class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1">Status</label>
                <select name="status" class="w-full border rounded-lg p-2">
                    <option value="available">Available</option>
                    <option value="borrowed">Borrowed</option>
                    <option value="damaged">Damaged</option>
                </select>
            </div>

            <div class="flex justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('addItemModal').close()" class="px-4 py-2 border rounded-lg">Batal</button>
                <button class="px-6 py-2 bg-blue-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </dialog>
</x-app-layout>

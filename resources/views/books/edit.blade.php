<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Buku</h1>

        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}"
                    class="w-full border rounded-lg p-2" required>
            </div>

            <!-- ISBN -->
            <div>
                <label class="block mb-1 font-medium">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                    class="w-full border rounded-lg p-2">
            </div>

            <!-- Tahun Terbit -->
            <div>
                <label class="block mb-1 font-medium">Tahun Terbit</label>
                <input type="number" name="publication_year"
                    value="{{ old('publication_year', $book->publication_year) }}" class="w-full border rounded-lg p-2"
                    placeholder="Contoh: 2024">
            </div>

            <!-- Publisher -->
            <div>
                <label class="block mb-1 font-medium">Penerbit</label>
                <select name="publisher_id" class="w-full border rounded-lg p-2">
                    @foreach($publishers as $publisher)
                        <option value="{{ $publisher->id }}" {{ $publisher->id == $book->publisher_id ? 'selected' : '' }}>
                            {{ $publisher->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Category -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select name="category_id" class="w-full border rounded-lg p-2">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == $book->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Author (Manual Input) -->
            <div>
                <label class="block mb-1 font-medium">Penulis</label>
                <input type="text" name="author"
                    value="{{ old('author', $book->authors->pluck('name')->implode(', ')) }}"
                    class="w-full border rounded-lg p-2" placeholder="Contoh: Andrea Hirata, Tere Liye">
                <p class="text-xs text-gray-500 mt-1">Pisahkan lebih dari satu penulis dengan koma (,)</p>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg p-2"
                    placeholder="Tuliskan sinopsis atau deskripsi buku">{{ old('description', $book->description) }}</textarea>
            </div>

            <!-- Total Copies -->
            <div>
                <label class="block mb-1 font-medium">Total Stok</label>
                <input type="number" name="total_copies" min="1" value="{{ old('total_copies', $book->total_copies) }}"
                    class="w-full border rounded-lg p-2">
            </div>

            <!-- Available Copies -->
            <div>
                <label class="block mb-1 font-medium">Stok Tersedia</label>
                <input type="number" name="available_copies" min="0"
                    value="{{ old('available_copies', $book->available_copies) }}" class="w-full border rounded-lg p-2">
            </div>

            <!-- Language -->
            <div>
                <label class="block mb-1 font-medium">Bahasa</label>
                <input type="text" name="language" value="{{ old('language', $book->language) }}"
                    class="w-full border rounded-lg p-2" placeholder="Contoh: Indonesia">
            </div>

            <!-- Edition -->
            <div>
                <label class="block mb-1 font-medium">Edisi</label>
                <input type="text" name="edition" value="{{ old('edition', $book->edition) }}"
                    class="w-full border rounded-lg p-2" placeholder="Misal: Edisi ke-2">
            </div>

            <!-- Price -->
            <div>
                <label class="block mb-1 font-medium">Harga (Rp)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $book->price) }}"
                    class="w-full border rounded-lg p-2" placeholder="Masukkan harga buku jika diperlukan">
            </div>

            <!-- Status -->
            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" class="w-full border rounded-lg p-2">
                    <option value="ACTIVE" {{ $book->status === 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                    <option value="INACTIVE" {{ $book->status === 'INACTIVE' ? 'selected' : '' }}>Non-Aktif</option>
                    <option value="REMOVED" {{ $book->status === 'REMOVED' ? 'selected' : '' }}>Dihapus</option>
                </select>
            </div>

            <!-- Cover -->
            <div>
                <label class="block mb-1 font-medium">Cover Buku</label>
                @if ($book->cover_image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="Cover Buku"
                            class="w-32 h-40 object-cover rounded shadow">
                    </div>
                @endif
                <input type="file" name="cover_image" accept="image/*" class="w-full border rounded-lg p-2">
                <p class="text-xs text-gray-500 mt-1">Upload gambar baru untuk mengganti cover</p>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('books.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                    Update
                </button>
            </div>
        </form>
    </div>

    <!-- Preview cover sebelum upload -->
    <script>
        const inputFile = document.querySelector('input[name="cover_image"]');
        const preview = document.querySelector('img[alt="Cover Buku"]');
        inputFile?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    if (preview) preview.src = ev.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-app-layout>
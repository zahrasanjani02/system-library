<!-- resources/views/books/create.blade.php -->
<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Tambah Buku</h1>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Judul -->
            <div>
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- ISBN -->
            <div>
                <label class="block mb-1 font-medium">ISBN</label>
                <input type="text" name="isbn" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Tahun Terbit -->
            <div>
                <label class="block mb-1 font-medium">Tahun Terbit</label>
                <input type="number" name="publication_year" class="w-full border rounded-lg p-2" placeholder="2024"
                    required>
            </div>

            <!-- Publisher -->
            <div>
                <label class="block mb-1 font-medium">Publisher</label>
                <select name="publisher_id" class="w-full border rounded-lg p-2" required>
                    <option value="">-- Pilih Publisher --</option>
                    @foreach($publishers as $publisher)
                        <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Category -->
            <div>
                <label class="block mb-1 font-medium">Category</label>
                <select name="category_id" class="w-full border rounded-lg p-2" required>
                    <option value="">-- Pilih Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Author (Manual Input) -->
            <div>
                <label class="block mb-1 font-medium">Penulis</label>
                <input type="text" name="author" class="w-full border rounded-lg p-2"
                    placeholder="Contoh: Tere Liye, Dee Lestari">
            </div>


            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg p-2"
                    placeholder="Opsional"></textarea>
            </div>

            <!-- Total Copies -->
            <div>
                <label class="block mb-1 font-medium">Total Stok</label>
                <input type="number" name="total_copies" class="w-full border rounded-lg p-2" min="1"
                    placeholder="Misal: 5">
            </div>

            <!-- Available Copies -->
            <div>
                <label class="block mb-1 font-medium">Stok Tersedia</label>
                <input type="number" name="available_copies" class="w-full border rounded-lg p-2" min="0"
                    placeholder="Misal: 5">
            </div>

            <!-- Language -->
            <div>
                <label class="block mb-1 font-medium">Bahasa</label>
                <input type="text" name="language" class="w-full border rounded-lg p-2" placeholder="Contoh: Indonesia">
            </div>

            <!-- Edition -->
            <div>
                <label class="block mb-1 font-medium">Edisi</label>
                <input type="text" name="edition" class="w-full border rounded-lg p-2" placeholder="Misal: Edisi ke-2">
            </div>

            <!-- Price -->
            <div>
                <label class="block mb-1 font-medium">Harga (Rp)</label>
                <input type="number" step="0.01" name="price" class="w-full border rounded-lg p-2"
                    placeholder="Opsional">
            </div>

            <!-- Status -->
            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" class="w-full border rounded-lg p-2">
                    <option value="ACTIVE">Aktif</option>
                    <option value="INACTIVE">Non-Aktif</option>
                    <option value="REMOVED">Dihapus</option>
                </select>
            </div>

            <!-- Cover -->
            <div>
                <label class="block mb-1 font-medium">Cover Buku</label>
                <input type="file" name="cover_image" accept="image/*" class="w-full border rounded-lg p-2">
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('books.index') }}" class="px-4 py-2 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
<!-- resources/views/books/create.blade.php -->
<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Tambah Buku</h1>
        <form action="{{ route('books.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">ISBN</label>
                <input type="text" name="isbn" class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tahun Terbit</label>
                <input type="number" name="publication_year" class="w-full border rounded-lg p-2" placeholder="2024" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Publisher</label>
                <select name="publisher_id" class="w-full border rounded-lg p-2" required>
                    <option value="">-- Pilih Publisher --</option>
                    @foreach($publishers as $publisher)
                        <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Category</label>
                <select name="category_id" class="w-full border rounded-lg p-2" required>
                    <option value="">-- Pilih Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 font-medium">Penulis (Author)</label>
                <div class="space-y-2">
                    @foreach($authors as $author)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="authors[]" value="{{ $author->id }}">
                            <span>{{ $author->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg p-2" placeholder="Opsional"></textarea>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('books.index') }}" class="px-4 py-2">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>

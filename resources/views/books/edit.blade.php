<x-app-layout>
    <div class="p-6 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Edit Buku</h1>

        <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label class="block mb-1 font-medium">Judul</label>
                <input type="text" name="title" value="{{ $book->title }}" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- ISBN -->
            <div>
                <label class="block mb-1 font-medium">ISBN</label>
                <input type="text" name="isbn" value="{{ $book->isbn }}" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Tahun Terbit -->
            <div>
                <label class="block mb-1 font-medium">Tahun Terbit</label>
                <input type="number" name="publication_year" value="{{ $book->publication_year }}" class="w-full border rounded-lg p-2" required>
            </div>

            <!-- Publisher -->
            <div>
                <label class="block mb-1 font-medium">Publisher</label>
                <select name="publisher_id" class="w-full border rounded-lg p-2" required>
                    @foreach($publishers as $publisher)
                        <option value="{{ $publisher->id }}" {{ $publisher->id == $book->publisher_id ? 'selected' : '' }}>
                            {{ $publisher->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Category -->
            <div>
                <label class="block mb-1 font-medium">Category</label>
                <select name="category_id" class="w-full border rounded-lg p-2" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == $book->category_id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Authors -->
            <div>
                <label class="block mb-2 font-medium">Penulis (Author)</label>
                <div class="space-y-2">
                    @foreach($authors as $author)
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" name="authors[]" value="{{ $author->id }}" {{ $book->authors->contains($author->id) ? 'checked' : '' }}>
                            <span>{{ $author->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full border rounded-lg p-2">{{ $book->description }}</textarea>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('books.index') }}" class="px-4 py-2 border rounded-lg">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg shadow">Update</button>
            </div>
        </form>
    </div>
</x-app-layout>

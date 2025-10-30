<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    /**
     * Tampilkan daftar semua Buku.
     * Memerlukan: book.read.books
     */
    public function index()
    {
        if (!Auth::user()->hasPermission('book.read.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk melihat daftar buku.');
        }

        $books = Book::with(['authors', 'publisher', 'category'])->paginate(10);

        return view('books.index', compact('books'));
    }

    /**
     * Tampilkan form untuk membuat Buku baru.
     * Memerlukan: book.create.books
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('book.create.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk menambah buku.');
        }

        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('authors', 'publishers', 'categories'));
    }

    /**
     * Simpan Buku baru ke database.
     * Memerlukan: book.create.books
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20|unique:books',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'author' => 'nullable|string', // input manual
            'total_copies' => 'nullable|integer|min:1',
            'available_copies' => 'nullable|integer|min:0',
            'language' => 'nullable|string|max:50',
            'edition' => 'nullable|string|max:100',
            'price' => 'nullable|numeric',
            'status' => 'nullable|in:ACTIVE,INACTIVE,REMOVED',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        // Simpan cover (jika ada)
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // Tambahkan default jika kosong
        $validated['status'] = $validated['status'] ?? 'ACTIVE';

        unset($validated['author']);

        // Simpan buku ke DB
        $book = Book::create($validated);

        // Proses penulis manual
        if (!empty($validated['author'])) {
            $authors = explode(',', $validated['author']);
            $authorIds = [];

            foreach ($authors as $authorName) {
                $trimmed = trim($authorName);
                if (!$trimmed)
                    continue;

                $author = Author::firstOrCreate(['name' => $trimmed]);
                $authorIds[] = $author->id;
            }

            $book->authors()->sync($authorIds);
        }

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }



    /**
     * Tampilkan detail Buku.
     * Memerlukan: book.read.books
     */
    public function show(Book $book)
    {
        if (!Auth::user()->hasPermission('book.read.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk melihat detail buku.');
        }

        $book->load(['authors', 'publisher', 'category', 'items']);

        return view('books.show', compact('book'));
    }

    /**
     * Tampilkan form untuk mengedit Buku.
     * Memerlukan: book.update.books
     */
    public function edit(Book $book)
    {
        if (!Auth::user()->hasPermission('book.update.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk mengedit buku.');
        }

        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $book->load('authors');

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

    /**
     * Update Buku di database.
     * Memerlukan: book.update.books
     */
    public function update(Request $request, Book $book)
    {
        if (!Auth::user()->hasPermission('book.update.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk memperbarui buku.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books')->ignore($book->id)],
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'author' => 'nullable|string|max:255', // hanya untuk input manual, tidak disimpan langsung
            'description' => 'nullable|string',
            'total_copies' => 'nullable|integer|min:1',
            'available_copies' => 'nullable|integer|min:0',
            'language' => 'nullable|string|max:50',
            'edition' => 'nullable|string|max:100',
            'price' => 'nullable|numeric',
            'status' => 'nullable|in:ACTIVE,INACTIVE,REMOVED',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        // Jika ada cover baru, hapus cover lama
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::exists('public/' . $book->cover_image)) {
                Storage::delete('public/' . $book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        // Tambahkan default status jika kosong
        $validated['status'] = $validated['status'] ?? 'ACTIVE';

        // Hapus key 'author' sebelum update buku (karena bukan kolom tabel)
        unset($validated['author']);

        // Update data buku
        $book->update($validated);

        // Proses update penulis (manual input)
        if (!empty($request->author)) {
            $authors = explode(',', $request->author);
            $authorIds = [];

            foreach ($authors as $authorName) {
                $trimmed = trim($authorName);
                if (!$trimmed)
                    continue;

                $author = Author::firstOrCreate(['name' => $trimmed]);
                $authorIds[] = $author->id;
            }

            $book->authors()->sync($authorIds);
        } else {
            // kalau field author dikosongin, hapus relasi
            $book->authors()->detach();
        }

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }



    /**
     * Hapus Buku dari database.
     * Memerlukan: book.delete.books
     */
    public function destroy(Book $book)
    {
        // 1️⃣ Cek permission
        if (!Auth::user()->hasPermission('book.delete.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk menghapus buku.');
        }

        // 2️⃣ Lepas relasi penulis
        $book->authors()->detach();

        // 3️⃣ Hapus semua item fisik yang berelasi
        if ($book->items()->exists()) {
            $book->items()->delete();
        }

        // 4️⃣ Hapus cover jika ada
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // 5️⃣ Hapus buku dari database
        $book->delete();

        // 6️⃣ Redirect dengan pesan sukses
        return redirect()->route('books.index')
            ->with('success', 'Buku dan semua item terkait berhasil dihapus!');
    }

}

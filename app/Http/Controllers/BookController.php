<?php

namespace App\Http\Controllers;

use App\Models\Book;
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
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.read.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk melihat daftar buku.');
        }

        // Ambil data buku, termasuk relasi Author, Publisher, dan Category untuk tampilan tabel yang efisien
        $books = Book::with(['authors', 'publisher', 'category'])
                    ->paginate(10);

        return view('books.index', compact('books'));
    }

    /**
     * Tampilkan form untuk membuat Buku baru.
     * Memerlukan: book.create.books
     */
    public function create()
    {
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.create.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk menambah buku.');
        }
        
        // Ambil data pendukung untuk dropdown di form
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
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.create.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk menyimpan buku.');
        }

        // 1. Validasi Data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn|max:50',
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id', // Pastikan setiap ID author ada di tabel authors
        ]);

        // 2. Simpan Buku
        $book = Book::create($validatedData);

        // 3. Simpan Relasi Many-to-Many (Authors)
        $book->authors()->attach($validatedData['authors']);

        return redirect()->route('books.index')
                         ->with('success', 'Buku baru berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail Buku.
     * Memerlukan: book.read.books
     */
    public function show(Book $book)
    {
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.read.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk melihat detail buku.');
        }

        // Eager load relasi yang diperlukan untuk halaman detail
        $book->load(['authors', 'publisher', 'category', 'items']);

        return view('books.show', compact('book'));
    }

    /**
     * Tampilkan form untuk mengedit Buku.
     * Memerlukan: book.update.books
     */
    public function edit(Book $book)
    {
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.update.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk mengedit buku.');
        }
        
        // Ambil data pendukung dan relasi yang sudah ada
        $authors = Author::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        $book->load('authors'); // Load authors saat ini

        return view('books.edit', compact('book', 'authors', 'publishers', 'categories'));
    }

    /**
     * Update Buku yang sudah ada di database.
     * Memerlukan: book.update.books
     */
    public function update(Request $request, Book $book)
    {
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.update.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk memperbarui buku.');
        }

        // 1. Validasi Data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            // Rule::ignore($book->id) memastikan ISBN unik, kecuali untuk buku yang sedang diupdate
            'isbn' => ['required', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book->id)],
            'publication_year' => 'required|integer|min:1900|max:' . date('Y'),
            'publisher_id' => 'required|exists:publishers,id',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'authors' => 'required|array',
            'authors.*' => 'exists:authors,id',
        ]);

        // 2. Update Buku
        $book->update($validatedData);

        // 3. Sinkronisasi Relasi Many-to-Many (Authors)
        $book->authors()->sync($validatedData['authors']);

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Hapus Buku dari database.
     * Memerlukan: book.delete.books
     */
    public function destroy(Book $book)
    {
        // Otorisasi: Cek Permission
        if (!Auth::user()->hasPermission('book.delete.books')) {
            abort(403, 'Aksi tidak diizinkan: Anda tidak memiliki izin untuk menghapus buku.');
        }

        // Hapus entri di tabel pivot (book_authors)
        $book->authors()->detach();

        // Cek apakah ada Item Buku yang terkait (Book Items)
        if ($book->items()->count() > 0) {
            return redirect()->route('books.index')
                            ->with('error', 'Tidak dapat menghapus buku karena masih memiliki item fisik terkait.');
        }

        // Hapus Buku
        $book->delete();

        return redirect()->route('books.index')
                         ->with('success', 'Buku berhasil dihapus!');
    }
}

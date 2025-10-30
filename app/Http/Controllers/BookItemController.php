<?php

namespace App\Http\Controllers;

use App\Models\BookItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookItemController extends Controller
{
    /**
     * Simpan item buku baru.
     */
    public function store(Request $request)
    {
        // Validasi input dari modal
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'code' => 'required|string|max:50|unique:book_items,code',
            'status' => 'required|in:available,borrowed,damaged',
        ]);

        // Simpan data ke database
        BookItem::create($validated);

        return redirect()->route('books.show', $validated['book_id'])
            ->with('success', 'Item buku berhasil ditambahkan!');
    }

    /**
     * Hapus item buku.
     */
    public function destroy(BookItem $bookItem)
    {
        $bookItem->delete();

        return back()->with('success', 'Item buku berhasil dihapus!');
    }
}

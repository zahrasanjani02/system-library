<?php

namespace App\Http\Controllers;

use App\Models\BookItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookItemController extends Controller
{
    /**
     * Simpan eksemplar (book item) baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'code' => 'required|string|unique:book_items,code',
            'status' => ['required', Rule::in(['available', 'borrowed', 'damaged'])],
        ]);

        BookItem::create($validated);

        return back()->with('success', 'Item buku berhasil ditambahkan!');
    }

    /**
     * Hapus eksemplar (book item).
     */
    public function destroy(BookItem $book_item)
    {
        $book_item->delete();

        return back()->with('success', 'Item buku berhasil dihapus!');
    }
}

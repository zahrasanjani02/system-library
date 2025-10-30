<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class MemberDashboardController extends Controller
{
    /**
     * Member Dashboard - Tampilkan daftar buku
     */
    public function index(Request $request)
    {
        // Ambil member yang login
        $member = auth()->user()->member;

        // Filter by category (optional)
        $categoryId = $request->query('category');

        // Search by title or author (optional)
        $search = $request->query('search');

        // Query books
        $booksQuery = Book::available()->with('category');

        if ($categoryId) {
            $booksQuery->where('category_id', $categoryId);
        }

        if ($search) {
            $booksQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $booksQuery->paginate(12);
        $categories = Category::all();

        return view('member.dashboard', compact('books', 'categories', 'member'));
    }

    /**
     * Lihat detail buku
     */
    public function bookDetail(Book $book)
    {
        $book->load('category', 'bookItems');
        $member = auth()->user()->member;

        return view('member.book-detail', compact('book', 'member'));
    }
}
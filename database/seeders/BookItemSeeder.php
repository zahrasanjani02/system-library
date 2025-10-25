<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookItem;
use App\Models\Book;

class BookItemSeeder extends Seeder
{
    public function run(): void
    {
        $status_options = ['available', 'borrowed', 'damaged'];

        $books = Book::all();

        foreach ($books as $book) {
            $item_count = rand(2, 3); // setiap buku 2-3 item
            for ($i = 1; $i <= $item_count; $i++) {
                $code = strtoupper(substr($book->title, 0, 2)) . sprintf('%03d', $i);

                BookItem::updateOrCreate(
                    ['code' => $code],
                    [
                        'book_id' => $book->id,
                        'status' => $status_options[array_rand($status_options)]
                    ]
                );
            }
        }
    }
}

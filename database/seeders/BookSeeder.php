<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Bumi',
                'isbn' => '1234567890',
                'publication_year' => 2012,
                'publisher_id' => 1,
                'category_id' => 1,
                'description' => 'Novel fantasi karya Tere Liye'
            ],
            [
                'title' => 'Laskar Pelangi',
                'isbn' => '0987654321',
                'publication_year' => 2005,
                'publisher_id' => 2,
                'category_id' => 1,
                'description' => 'Novel inspiratif karya Andrea Hirata'
            ],
            [
                'title' => 'Pemrograman PHP',
                'isbn' => '1112223334',
                'publication_year' => 2020,
                'publisher_id' => 3,
                'category_id' => 3,
                'description' => 'Buku panduan PHP untuk pemula'
            ],
            [
                'title' => 'Detektif Conan Vol.1',
                'isbn' => '5556667778',
                'publication_year' => 1994,
                'publisher_id' => 1,
                'category_id' => 2,
                'description' => 'Komik misteri detektif'
            ],
            [
                'title' => 'Algoritma dan Struktur Data',
                'isbn' => '9998887776',
                'publication_year' => 2018,
                'publisher_id' => 2,
                'category_id' => 3,
                'description' => 'Buku referensi ilmu komputer'
            ],
        ];

        foreach ($books as $index => $data) {
            $book = Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'title' => $data['title'],
                    'publication_year' => $data['publication_year'],
                    'publisher_id' => $data['publisher_id'],
                    'category_id' => $data['category_id'],
                    'description' => $data['description']
                ]
            );

            // Attach random authors (1-2 author)
            $author_ids = [1,2,3];
            shuffle($author_ids);
            $book->authors()->sync(array_slice($author_ids, 0, rand(1,2)));
        }
    }
}

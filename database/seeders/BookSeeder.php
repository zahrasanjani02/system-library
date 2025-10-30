<?php
namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // Buat categories
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Novel dan cerita fiksi'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku pengetahuan umum'],
            ['name' => 'Teknologi', 'description' => 'Buku tentang teknologi dan pemrograman'],
            ['name' => 'Sejarah', 'description' => 'Buku sejarah dan biografi'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        // Buat buku sample
        $books = [
            [
                'title' => 'Algoritma Pemrograman',
                'author' => 'Abdul Kadir',
                'publisher' => 'Penerbit Informatika',
                'publication_year' => 2021,
                'category_id' => 3,
                'description' => 'Buku dasar tentang algoritma dan pemrograman untuk pemula',
                'total_copies' => 5,
                'available_copies' => 3,
                'language' => 'Indonesia',
                'pages' => 450,
                'status' => 'ACTIVE'
            ],
            [
                'title' => 'Filosofi Timur',
                'author' => 'Soemanto',
                'publisher' => 'Sinar Harapan',
                'publication_year' => 2020,
                'category_id' => 4,
                'description' => 'Pengenalan filosofi timur dan budaya Asia',
                'total_copies' => 3,
                'available_copies' => 2,
                'language' => 'Indonesia',
                'pages' => 320,
                'status' => 'ACTIVE'
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang',
                'publication_year' => 2005,
                'category_id' => 1,
                'description' => 'Novel inspiratif tentang anak-anak di Belitung',
                'total_copies' => 8,
                'available_copies' => 5,
                'language' => 'Indonesia',
                'pages' => 534,
                'status' => 'ACTIVE'
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
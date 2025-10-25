<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = ['Tere Liye', 'Andrea Hirata', 'Budi Santosa'];

        foreach ($authors as $name) {
            Author::updateOrCreate(['name' => $name]);
        }
    }
}

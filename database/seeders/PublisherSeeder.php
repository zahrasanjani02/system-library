<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = ['Gramedia', 'Erlangga', 'Mizan'];

        foreach ($publishers as $name) {
            Publisher::updateOrCreate(['name' => $name]);
        }
    }
}

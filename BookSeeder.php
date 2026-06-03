<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Book::create([
                'category_id' => rand(1, 5),
                'title' => 'Buku Laravel Dasar ' . $i,
                'author' => 'Penulis ' . $i,
                'publisher' => 'Penerbit Kampus',
                'publication_year' => rand(2018, 2026),
                'description' => 'Deskripsi buku fiktif untuk simulasi data.',
                'cover_image_path' => null
            ]);
        }
    }
}
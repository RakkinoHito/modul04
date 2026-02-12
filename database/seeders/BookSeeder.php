<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book; // Jangan lupa ini agar Model Book terbaca

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Book::insert([
            [
                'category_id' => 1,
                'judul' => 'Laravel Dasar',
                'penulis' => 'Taylor',
                'tahun_terbit' => 2024,
                'stok' => 5
            ],
            [
                'category_id' => 2,
                'judul' => 'Fisika Modern',
                'penulis' => 'Einstein',
                'tahun_terbit' => 2020,
                'stok' => 3
            ],
        ]);
    }
}
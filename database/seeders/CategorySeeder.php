<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // Bagian ini penting agar model terbaca

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::create([
    'nama_kategori' => 'Teknologi', 
    'deskripsi' => 'Buku seputar IT dan Komputer'
        ]);
        Category::insert([
            ['nama_kategori' => 'Teknologi'],
            ['nama_kategori' => 'Sains'],
            ['nama_kategori' => 'Sastra'],
        ]);
    }
}
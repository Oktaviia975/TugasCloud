<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         for ($i = 1; $i <= 100; $i++) {
        DB::table('books')->insert([
            'title' => 'Judul Buku ke-' . $i,
            'Author' => 'Penulis ' . $i,
            'year' => rand(1990, 2025),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

}
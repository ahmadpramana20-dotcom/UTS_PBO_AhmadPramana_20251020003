<?php

namespace Database\Seeders;

use App\Models\Category;                                    // <- 1. TAMBAH di sini
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // <- 2. ISI method run() dengan ini (ganti tulisan // saja)
        foreach (['Fasilitas rusak', 'Parkiran', 'Kebersihan', 'Keamanan', 'Pelecehan', 'Kekerasan', 'Lainnya'] as $nama) {
            Category::firstOrCreate(['name' => $nama]);
        }
    }
}
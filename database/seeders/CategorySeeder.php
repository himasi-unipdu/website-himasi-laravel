<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Berita Utama', 'slug' => 'berita-utama'],
            ['name' => 'Kegiatan', 'slug' => 'kegiatan'],
            ['name' => 'Prestasi', 'slug' => 'prestasi'],
            ['name' => 'Opini Mahasiswa', 'slug' => 'opini-mahasiswa'],
        ]);
    }
}
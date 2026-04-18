<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            ['key' => 'site_name', 'value' => 'HIMASI U-NIVERSE', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Wadah aspirasi dan kreasi mahasiswa Sistem Informasi.', 'type' => 'text'],
            ['key' => 'site_logo', 'value' => null, 'type' => 'image'],
            ['key' => 'instagram_link', 'value' => 'https://instagram.com/himasi_official', 'type' => 'text'],
            ['key' => 'email_contact', 'value' => 'info@himasi.univ.ac.id', 'type' => 'text'],
            
        ]);
    }
}
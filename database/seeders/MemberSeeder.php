<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Period;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $period = Period::firstOrCreate(['name' => '2025/2026'], [
            'is_active' => true,
            'start_date' => '2025-01-01',
            'end_date' => '2026-01-01'
        ]);

        Member::create([
            'name' => 'Budi Santoso',
            'department' => 'BPH',
            'position' => 'Ketua Himpunan',
            'period_id' => $period->id,
            'order' => 1,
            'instagram_link' => 'https://instagram.com/budis',
        ]);

        Member::create([
            'name' => 'Siti Aminah',
            'department' => 'BPH',
            'position' => 'Sekretaris Umum',
            'period_id' => $period->id,
            'order' => 2,
            'instagram_link' => 'https://instagram.com/siti_a',
        ]);
    }
}
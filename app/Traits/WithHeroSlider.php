<?php

namespace App\Traits;

use App\Models\Hero;

trait WithHeroSlider
{
    public function getHeroSliders($customTitle = null, $customDesc = null)
    {
        $sliders = Hero::latest()->get()->map(function ($hero) use ($customTitle, $customDesc) {
            return [
                'img' => asset('storage/' . $hero->image),
                'title' => $customTitle ?? $hero->title,
                'desc' => $customDesc ?? $hero->desc,
                'btnText' => $hero->link ? 'Lihat Selengkapnya' : null,
                'btnLink' => $hero->link ?? '#',
            ];
        });

        if ($sliders->isEmpty()) {
            $sliders = collect([
                [
                    'img' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=1600&q=80',
                    'title' => $customTitle ?? 'Selamat Datang di HIMASI',
                    'desc' => $customDesc ?? 'Website Resmi Himpunan Mahasiswa Sistem Informasi',
                    'btnText' => null,
                    'btnLink' => '#'
                ]
            ]);
        }

        return $sliders;
    }
}

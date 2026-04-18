<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Setting;
use Illuminate\Http\Request;

use App\Traits\WithHeroSlider;

class GalleryController extends Controller
{
    use WithHeroSlider;

    private function getSettings()
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    public function index()
    {
        $albums = Album::withCount('photos')->latest()->get();
        $app_settings = $this->getSettings();
        $sliders = $this->getHeroSliders('Galeri', 'Dokumentasi Aktivitas dan Momen Berharga HIMASI');

        return view('gallery.index', compact('albums', 'app_settings', 'sliders'));
    }

    public function show($slug)
    {
        $album = Album::with('photos')->where('slug', $slug)->firstOrFail();
        $app_settings = $this->getSettings();

        return view('gallery.show', compact('album', 'app_settings'));
    }
}

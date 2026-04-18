<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspiration;

use App\Traits\WithHeroSlider;

class AspirationController extends Controller
{
    use WithHeroSlider;
    public function create()
    {
        $sliders = $this->getHeroSliders('Serap Aspirasi', 'Sampaikan Aspirasi Anda untuk Kemajuan HIMASI');
        return view('aspirations.create', compact('sliders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Aspiration::create($validated);

        return redirect()->back()->with('success', 'Aspirasi Anda berhasil dikirim! Terima kasih atas masukan Anda.');
    }
}

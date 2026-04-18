<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index()
    {
        $heroes = Hero::latest()->get();
        return view('admin.heroes.index', compact('heroes'));
    }

    public function create()
    {
        return view('admin.heroes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048', // Maksimal 2MB
            'title' => 'nullable|string',
            'link' => 'nullable|url',
        ]);

        $path = $request->file('image')->store('heroes', 'public');

        Hero::create([
            'title' => $request->title,
            'desc' => $request->desc,
            'link' => $request->link,
            'image' => $path,
        ]);

        return redirect()->route('admin.heroes.index')->with('success', 'Slide berhasil ditambahkan!');
    }

    public function edit(Hero $hero)
    {
        return view('admin.heroes.edit', compact('hero'));
    }

    public function update(Request $request, Hero $hero)
    {
        $request->validate([
            'image' => 'nullable|image|max:2048', // Opsional saat edit
            'title' => 'nullable|string',
            'link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($hero->image)
                Storage::disk('public')->delete($hero->image);
            // Simpan gambar baru
            $path = $request->file('image')->store('heroes', 'public');
            $hero->image = $path;
        }

        $hero->title = $request->title;
        $hero->desc = $request->desc;
        $hero->link = $request->link;
        $hero->save();

        return redirect()->route('admin.heroes.index')->with('success', 'Slide berhasil diperbarui!');
    }

    public function destroy(Hero $hero)
    {
        if ($hero->image)
            Storage::disk('public')->delete($hero->image);
        $hero->delete();
        return redirect()->route('admin.heroes.index')->with('success', 'Slide dihapus!');
    }
}
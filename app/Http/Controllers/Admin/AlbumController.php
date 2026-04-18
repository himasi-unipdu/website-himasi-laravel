<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    // List Album
    public function index()
    {
        $albums = Album::withCount('photos')->latest()->get();
        return view('admin.albums.index', compact('albums'));
    }

    // Form Tambah Album
    public function create()
    {
        return view('admin.albums.create');
    }

    // Simpan Album
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('albums/covers', 'public');
        }

        Album::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'cover_image' => $imagePath,
        ]);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil dibuat!');
    }

    // Form Edit Album
    public function edit(Album $album)
    {
        return view('admin.albums.edit', compact('album'));
    }

    // Update Album
    public function update(Request $request, Album $album)
    {
        $request->validate([
            'title' => 'required|max:255',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
        ];

        if ($request->hasFile('cover_image')) {
            if ($album->cover_image)
                Storage::disk('public')->delete($album->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('albums/covers', 'public');
        }

        $album->update($data);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil diperbarui!');
    }

    // Hapus Album
    public function destroy(Album $album)
    {
        // Hapus cover
        if ($album->cover_image)
            Storage::disk('public')->delete($album->cover_image);

        // Hapus semua foto di dalam album (file fisik)
        foreach ($album->photos as $photo) {
            if (Storage::disk('public')->exists($photo->image_path)) {
                Storage::disk('public')->delete($photo->image_path);
            }
        }

        // Data di database akan terhapus otomatis via cascade (di migrasi) atau via model relationship delete
        $album->delete();

        return redirect()->route('admin.albums.index')->with('success', 'Album dan semua fotonya berhasil dihapus!');
    }

    // Halaman Kelola Foto dalam Album
    public function show(Album $album)
    {
        return view('admin.albums.show', compact('album'));
    }
}

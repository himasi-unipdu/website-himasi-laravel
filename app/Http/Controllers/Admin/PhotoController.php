<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    // Simpan Foto ke Album
    public function store(Request $request, Album $album)
    {
        $request->validate([
            'images.*' => 'required|image|max:10240', // Max 10MB per file
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('albums/photos', 'public');

                Photo::create([
                    'album_id' => $album->id,
                    'image_path' => $path,
                    'caption' => $file->getClientOriginalName(), // Default caption nama file
                ]);
            }
        }

        return redirect()->back()->with('success', 'Foto berhasil diupload!');
    }

    // Hapus Foto
    public function destroy(Photo $photo)
    {
        if (Storage::disk('public')->exists($photo->image_path)) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return redirect()->back()->with('success', 'Foto dihapus!');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import Str untuk bikin slug otomatis
use Illuminate\Support\Facades\Auth; // Import Auth untuk ambil ID admin login
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // 1. Tampilkan Daftar Berita
    public function index()
    {
        // Ambil berita terbaru dengan relasi kategori
        $posts = Post::with('category')->latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    // 2. Tampilkan Form Tambah
    public function create()
    {
        $categories = Category::all(); // Kirim data kategori ke form
        return view('admin.posts.create', compact('categories'));
    }

    // 3. Simpan Berita Baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Thumbnail
        $imagePath = null;
        if ($request->hasFile('thumbnail')) {
            $imagePath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Post::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title), // Bikin slug dari judul (Contoh: judul-berita)
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => Auth::id(), // ID Admin yang sedang login
            'thumbnail' => $imagePath,
            'status' => $request->status ?? 'draft',
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dibuat!');
    }
    // 4. Tampilkan Form Edit
    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required',
            'content' => 'required',
            'thumbnail' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // Update Slug jika judul berubah
        if ($request->title != $post->title) {
            $data['slug'] = Str::slug($request->title);
        }

        // Handle Ganti Gambar
        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail)
                Storage::disk('public')->delete($post->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil diperbarui!');
    }

    // Jangan lupa tambahkan method destroy (hapus) juga jika belum
    public function destroy(Post $post)
    {
        if ($post->thumbnail)
            Storage::disk('public')->delete($post->thumbnail);
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Berita dihapus!');
    }
}
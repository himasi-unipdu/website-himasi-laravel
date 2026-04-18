<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'thumbnail', 'content', 
        'category_id', 'user_id', 'status'
    ];

    // Relasi: Berita milik satu Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Berita ditulis oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'description', 
        'price', 'stock', 'image', 'author', 'publisher', 
        'publication_year', 'pages', 'isbn'
    ];

    // Relasi: Buku itu milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
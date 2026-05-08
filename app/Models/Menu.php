<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name', 
        'price', 
        'stock', 
        'description', 
        'image', 
        'specifications'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'specifications' => 'array',
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];
    
    /**
     * Many-to-Many relationship with Category
     * 
     * Satu menu bisa memiliki banyak kategori (future-proof)
     * Tapi untuk sekarang, kita pakai single category dengan sync([id])
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_menu');
    }
    
    /**
     * Helper method untuk mendapatkan kategori utama (first category)
     * 
     * @return Category|null
     */
    public function getPrimaryCategoryAttribute()
    {
        return $this->categories->first();
    }
    
    /**
     * Helper method untuk mendapatkan nama kategori utama
     * 
     * @return string
     */
    public function getPrimaryCategoryNameAttribute()
    {
        return $this->primaryCategory?->name ?? 'Tanpa Kategori';
    }
}
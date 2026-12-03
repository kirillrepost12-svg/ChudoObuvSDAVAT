<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'manufacturer',
        'title',
        'image',
        'composition',
        'description',
        'price',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)
            ->withPivot('id', 'quantity')
            ->withTimestamps();
    }

    // Только размеры, которые есть в наличии
    public function availableSizes()
    {
        return $this->sizes()->wherePivot('quantity', '>', 0);
    }
}
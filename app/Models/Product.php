<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Đảm bảo tất cả các cột bạn đang sử dụng trong Seeder đều nằm trong fillable
    protected $fillable = [
        'name',
        'category_id',
        'description',
        'flavor',
        'price',
        'stock_quantity',
        'image_url',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
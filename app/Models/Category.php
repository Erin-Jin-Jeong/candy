<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    // Rất quan trọng cho firstOrCreate trong Seeder!
    protected $fillable = ['name'];
    
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
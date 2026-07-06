<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Voucher Game',
        'Musik & Hiburan',
        'Software & Produktivitas',
        'Produk Digital Edukasi',
    ];

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category',
        'image',
    ];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

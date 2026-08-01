<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'photo', 'name', 'price', 'stock', 'description', 'status', 'slug'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            // generate slug otomatis dari nama produk
            if (empty($product->slug) || $product->isDirty('name')) {
                $baseSlug = Str::slug($product->name);
                $slug = $baseSlug;
                $counter = 1;

                // pastikan slug unik, kalau sudah ada tambahkan angka di belakang
                while (static::where('slug', $slug)->where('id', '!=', $product->id ?? 0)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $product->slug = $slug;
            }

            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if ($product->stock <= 0) {
                $product->status = false;
            } elseif ($product->isDirty('stock') && $product->getOriginal('stock') <= 0) {
                $product->status = true;
            }
        });
    }
}
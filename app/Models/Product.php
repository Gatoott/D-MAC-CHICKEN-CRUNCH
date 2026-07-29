<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'photo', 'name', 'price', 'stock', 'description', 'status'])]
class Product extends Model
{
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
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
            if ($product->stock <= 0) {
                // stock habis -> paksa nonaktif, gak peduli admin set apa
                $product->status = false;
            } elseif ($product->isDirty('stock') && $product->getOriginal('stock') <= 0) {
                // stock baru masuk lagi (sebelumnya 0, sekarang > 0) -> otomatis aktifkan lagi
                $product->status = true;
            }
            // kalau stock > 0 dan bukan baru restock, status mengikuti apapun yang di-set admin (manual override berlaku)
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['sale_id', 'product_id', 'qty', 'price', 'subtotal'])]
class Sale_items extends Model
{
    public function sale()
    {
        return $this->belongsTo(Sales::class);
    }
}

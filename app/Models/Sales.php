<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['invoice', 'subtotal'])]
class Sales extends Model
{
    public function items()
    {
        return $this->hasMany(Sale_items::class);
    }
}

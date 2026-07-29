<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kdoe_transaksi', 'user_id', 'total', 'metode_pembayaran'])]
class Transaction extends Model
{
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // kasir
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}

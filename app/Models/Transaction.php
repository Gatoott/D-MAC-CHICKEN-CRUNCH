<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_transaksi', 'user_id', 'total', 'metode_pembayaran', 'status', 'snap_token', 'snap_redirect_url'])]
class Transaction extends Model
{
    protected $guarded = [];

    public const STATUS_PENDING = 'pending';
    public const STATUS_SETTLEMENT = 'settlement';
    public const STATUS_EXPIRE = 'expire';
    public const STATUS_CANCEL = 'cancel';
    public const STATUS_DENY = 'deny';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // kasir
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}

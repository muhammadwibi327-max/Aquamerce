<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = ['user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Total harga semua item di cart
   // Hitung total harga semua item di cart ini
    public function getTotalAttribute(): float
    {
        return $this->items->sum(function ($item) {
            $price = $item->product->discount_price ?? $item->product->price;
            return $price * $item->quantity;
        });
    }

    // Hitung total jumlah item (bukan jumlah baris, tapi total qty)
    public function getItemCountAttribute(): int
    {
        return $this->items->sum('quantity');
    }
        
}
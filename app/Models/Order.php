<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'subtotal', 'shipping_cost', 'total',
        'status', 'payment_method', 'payment_status',
        'shipping_address', 'shipping_city', 'shipping_province',
        'shipping_postal_code', 'notes',
        'total'
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total'         => 'decimal:2',
    ];

    // ── Relasi ──
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ── Helper: Label status dalam Bahasa Indonesia ──
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'Menunggu Konfirmasi',
            'diproses'   => 'Sedang Diproses',
            'dikemas'    => 'Sedang Dikemas',
            'dikirim'    => 'Dalam Pengiriman',
            'selesai'    => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default      => ucfirst($this->status),
        };
    }

    // ── Helper: Emoji status ──
    public function getStatusEmojiAttribute(): string
    {
        return match($this->status) {
            'pending'    => '',
            'diproses'   => '',
            'dikemas'    => '',
            'dikirim'    => '',
            'selesai'    => '',
            'dibatalkan' => '',
            default      => '',
        };
    }

    // ── Helper: Kelas Tailwind untuk badge status ──
    public function getStatusClassAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'bg-amber-50 text-amber-800 border-amber-200',
            'diproses'   => 'bg-blue-50 text-blue-800 border-blue-200',
            'dikemas'    => 'bg-purple-50 text-purple-800 border-purple-200',
            'dikirim'    => 'bg-sky-50 text-sky-800 border-sky-200',
            'selesai'    => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'dibatalkan' => 'bg-red-50 text-red-800 border-red-200',
            default      => 'bg-gray-100 text-gray-700 border-gray-200',
        };
    }

    // ── Scope: Hanya order milik user tertentu ──
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }
}
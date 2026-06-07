<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MODEL: Wishlist
 *
 * FUNGSI:
 * Model ini merepresentasikan tabel `wishlists` di database.
 * Dalam Laravel, setiap tabel punya Model-nya sendiri.
 * Model = jembatan antara kode PHP dan tabel database.
 *
 * RELASI YANG ADA:
 * - Wishlist DIMILIKI OLEH 1 User (belongsTo User)
 * - Wishlist DIMILIKI OLEH 1 Product (belongsTo Product)
 *
 * CARA PAKAI:
 * // Cek apakah produk sudah di-wishlist user
 * Wishlist::where('user_id', auth()->id())->where('product_id', $productId)->exists();
 *
 * // Ambil semua wishlist user beserta data produknya
 * Wishlist::where('user_id', auth()->id())->with('product')->get();
 */
class Wishlist extends Model
{
    /**
     * Nama tabel di database
     * Laravel secara default akan mencari tabel 'wishlists' (plural dari 'Wishlist')
     * Ini explicit agar lebih jelas
     */
    protected $table = 'wishlists';

    /**
     * Kolom yang boleh diisi secara massal (mass assignment)
     * Ini WAJIB diisi untuk keamanan Laravel
     * Tanpa ini, Wishlist::create([...]) akan error
     */
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    /**
     * RELASI: Wishlist dimiliki oleh 1 User
     *
     * CARA PAKAI:
     * $wishlist->user → mengembalikan object User yang punya wishlist ini
     *
     * Contoh: "Wishlist ini milik siapa?"
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * RELASI: Wishlist merujuk ke 1 Product
     *
     * CARA PAKAI:
     * $wishlist->product → mengembalikan object Product
     *
     * Contoh: "Produk apa yang di-wishlist ini?"
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'discount_price',
        'stock',
        'weight',
        'is_active',
        'is_featured',
        'image',
    ];

    protected $casts = [
        'price'          => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
    ];

    // Produk milik satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Semua gambar produk
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // Gambar utama
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
                    ->where('is_primary', true);
    }

    // Cart items
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    // Order items
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Wishlist
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    // Produk sedang diskon?
    public function hasDiscount(): bool
    {
        return !is_null($this->discount_price)
            && $this->discount_price < $this->price;
    }

    // Harga aktif
    public function getActivePriceAttribute(): float
    {
        return $this->discount_price ?? $this->price;
    }

    // Persentase diskon
    public function getDiscountPercentAttribute(): int
    {
        if (!$this->hasDiscount()) {
            return 0;
        }

        return (int) round(
            (($this->price - $this->discount_price) / $this->price) * 100
        );
    }

    // Cek wishlist user login
    public function isWishlisted(): bool
    {
        if (!auth()->check()) {
            return false;
        }

        return $this->wishlists()
                    ->where('user_id', auth()->id())
                    ->exists();
    }

    public function testimonials()
        {
            return $this->hasMany(Testimonial::class);
        }
}
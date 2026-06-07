<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CONTROLLER: WishlistController
 *
 * FUNGSI:
 * Controller ini menangani semua aksi yang berhubungan dengan wishlist:
 * 1. index()   → Tampilkan halaman wishlist user (/wishlist)
 * 2. store()   → Tambah produk ke wishlist (POST /wishlist/{product})
 * 3. destroy() → Hapus produk dari wishlist (DELETE /wishlist/{product})
 *
 * KENAPA ERROR 404?
 * Error 404 terjadi karena salah satu (atau lebih) dari:
 * - Route /wishlist belum terdaftar di routes/web.php
 * - Controller belum dibuat / namespace salah
 * - Method di controller tidak ada
 * - Middleware auth belum dikonfigurasi dengan benar
 *
 * CARA MEMBUAT CONTROLLER INI:
 * php artisan make:controller WishlistController
 */
class WishlistController extends Controller
{
    /**
     * INDEX: Tampilkan halaman wishlist user
     *
     * ROUTE: GET /wishlist (nama: wishlist.index)
     *
     * ALUR:
     * 1. User buka /wishlist
     * 2. Ambil semua wishlist milik user yang login
     * 3. Eager load data produk (with 'product') agar tidak N+1 query
     * 4. Kirim ke view wishlist/index.blade.php
     *
     * @return View
     */
    public function index(): View
    {
        // Ambil semua wishlist milik user yang sedang login
        // with('product') = eager loading: ambil data produk sekaligus
        // Ini lebih efisien daripada query produk satu per satu di Blade
        $wishlists = Wishlist::where('user_id', auth()->id())
                             ->with('product')  // Eager load relasi product
                             ->latest()         // Urutkan terbaru dulu
                             ->get();

        // Kirim variable $wishlists ke view
        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * STORE: Tambah produk ke wishlist
     *
     * ROUTE: POST /wishlist/{product} (nama: wishlist.store)
     *
     * ALUR:
     * 1. User klik tombol ❤️ pada product card
     * 2. Form POST dikirim ke /wishlist/{product_id}
     * 3. Cek apakah produk sudah ada di wishlist
     * 4. Jika belum ada → tambahkan
     * 5. Jika sudah ada → beri pesan error / skip
     * 6. Redirect kembali ke halaman sebelumnya
     *
     * @param  Product $product  Laravel otomatis ambil Product berdasarkan {product} di URL
     * @return RedirectResponse
     */
    public function store(Product $product): RedirectResponse
    {
        // Cek apakah produk sudah ada di wishlist user ini
        $alreadyWishlisted = Wishlist::where('user_id', auth()->id())
                                     ->where('product_id', $product->id)
                                     ->exists();

        if ($alreadyWishlisted) {
            // Produk sudah ada di wishlist, beri pesan info
            return back()->with('info', "Produk \"{$product->name}\" sudah ada di wishlist kamu.");
        }

        // Produk belum ada → tambahkan ke wishlist
        Wishlist::create([
            'user_id'    => auth()->id(),   // ID user yang sedang login
            'product_id' => $product->id,   // ID produk yang di-klik
        ]);

        return back()->with('success', "Produk \"{$product->name}\" berhasil ditambahkan ke wishlist! ");
    }

    /**
     * DESTROY: Hapus produk dari wishlist
     *
     * ROUTE: DELETE /wishlist/{product} (nama: wishlist.destroy)
     *
     * ALUR:
     * 1. User klik tombol ❤️ (sudah aktif) atau tombol "Hapus" di halaman wishlist
     * 2. Request DELETE dikirim ke /wishlist/{product_id}
     * 3. Cari record wishlist milik user ini untuk produk ini
     * 4. Hapus record tersebut
     * 5. Redirect kembali
     *
     * KEAMANAN:
     * where('user_id', auth()->id()) memastikan user hanya bisa hapus wishlist MILIKNYA sendiri
     * User A tidak bisa hapus wishlist User B
     *
     * @param  Product $product
     * @return RedirectResponse
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Cari wishlist milik user yang login untuk produk ini
        $wishlist = Wishlist::where('user_id', auth()->id())
                            ->where('product_id', $product->id)
                            ->first();

        if (!$wishlist) {
            // Wishlist tidak ditemukan (mungkin sudah dihapus sebelumnya)
            return back()->with('info', 'Produk tidak ditemukan di wishlist kamu.');
        }

        // Hapus record wishlist
        $wishlist->delete();

        return back()->with('success', "Produk \"{$product->name}\" berhasil dihapus dari wishlist.");
    }

    /**
     * TOGGLE: Cara alternatif - satu endpoint untuk add & remove sekaligus
     *
     * ROUTE: POST /wishlist/{product}/toggle (opsional, tidak wajib)
     *
     * CARA KERJA TOGGLE:
     * - Jika produk BELUM ada di wishlist → tambahkan (seperti store)
     * - Jika produk SUDAH ada di wishlist → hapus (seperti destroy)
     *
     * Ini berguna jika kamu ingin 1 tombol saja yang bisa add & remove
     *
     * @param  Product $product
     * @return RedirectResponse
     */
    public function toggle(Product $product): RedirectResponse
    {
        $wishlist = Wishlist::where('user_id', auth()->id())
                            ->where('product_id', $product->id)
                            ->first();

        if ($wishlist) {
            // Sudah ada → hapus (unlike)
            $wishlist->delete();
            $message = "Produk \"{$product->name}\" dihapus dari wishlist.";
        } else {
            // Belum ada → tambah (like)
            Wishlist::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
            ]);
            $message = "Produk \"{$product->name}\" ditambahkan ke wishlist! ";
        }

        return back()->with('success', $message);
    }
}
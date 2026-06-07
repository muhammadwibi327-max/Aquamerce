<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // ══════════════════════════════════════════════════════
    // INDEX — Tampilkan halaman keranjang
    // GET /cart
    // ══════════════════════════════════════════════════════
    public function index()
    {
        // Ambil cart user yang sedang login,
        // sekaligus load semua item + produk + gambar (eager loading)
        $cart = Cart::where('user_id', auth()->id())
            ->with([
                'items.product.primaryImage',
                'items.product.category',
            ])
            ->first();

        // Hitung subtotal (loop semua item × harga aktif × qty)
        $subtotal  = 0;
        $itemCount = 0;

        if ($cart) {
            foreach ($cart->items as $item) {
                // Gunakan harga diskon kalau ada, jika tidak pakai harga normal
                $activePrice = $item->product->discount_price ?? $item->product->price;
                $subtotal   += $activePrice * $item->quantity;
                $itemCount  += $item->quantity;
            }
        }

        // Ongkir: GRATIS kalau subtotal >= 100.000
        $freeShipMin  = 100000;
        $shippingCost = $subtotal >= $freeShipMin ? 0 : 15000;
        $total        = $subtotal + $shippingCost;

        // Sisa yang harus dibeli agar gratis ongkir
        $remainingForFreeShip = max(0, $freeShipMin - $subtotal);

        return view('cart.index', compact(
            'cart',
            'subtotal',
            'shippingCost',
            'total',
            'itemCount',
            'freeShipMin',
            'remainingForFreeShip'
        ));
    }

    // ══════════════════════════════════════════════════════
    // ADD — Tambahkan produk ke cart
    // POST /cart/{product}
    // ══════════════════════════════════════════════════════
    public function add(Request $request, Product $product)
    {
        // Validasi: quantity wajib, angka, min 1, tidak melebihi stok
        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $product->stock,
            ],
        ], [
            'quantity.max' => 'Stok produk tidak mencukupi. Maks. ' . $product->stock . ' unit.',
            'quantity.min' => 'Jumlah minimum adalah 1.',
        ]);

        // Cek stok tersedia
        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, produk "' . $product->name . '" sudah habis stoknya.');
        }

        // LANGKAH 1: Dapatkan cart user, atau buat baru jika belum ada
        // firstOrCreate = cari dulu, kalau tidak ada baru buat
        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        // LANGKAH 2: Cek apakah produk ini sudah ada di cart
        $existingItem = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        if ($existingItem) {
            // Produk sudah ada → tambah quantity-nya
            $newQuantity = $existingItem->quantity + $request->quantity;

            // Pastikan tidak melebihi stok
            if ($newQuantity > $product->stock) {
                return back()->with('error',
                    'Stok tidak mencukupi. Di cart sudah ada ' . $existingItem->quantity .
                    ' unit. Stok tersisa: ' . $product->stock . ' unit.'
                );
            }

            $existingItem->update(['quantity' => $newQuantity]);

        } else {
            // Produk belum ada → tambah item baru
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity'   => $request->quantity,
            ]);
        }

        return back()->with('success',
            '"' . $product->name . '" berhasil ditambahkan ke keranjang! Jumlah: ' . $request->quantity . ' unit.'
        );
    }

    // ══════════════════════════════════════════════════════
    // UPDATE — Ubah jumlah item
    // PATCH /cart/items/{cartItem}
    // ══════════════════════════════════════════════════════
    public function update(Request $request, CartItem $cartItem)
    {
        // Pastikan item ini milik user yang sedang login
        $this->authorizeCartItem($cartItem);

        $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:' . $cartItem->product->stock,
            ],
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // ══════════════════════════════════════════════════════
    // REMOVE — Hapus satu item dari cart
    // DELETE /cart/items/{cartItem}
    // ══════════════════════════════════════════════════════
    public function remove(CartItem $cartItem)
    {
        $this->authorizeCartItem($cartItem);

        $productName = $cartItem->product->name;
        $cartItem->delete();

        return back()->with('success', '"' . $productName . '" berhasil dihapus dari keranjang.');
    }

    // ══════════════════════════════════════════════════════
    // CLEAR — Kosongkan seluruh cart
    // DELETE /cart
    // ══════════════════════════════════════════════════════
    public function clear()
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if ($cart) {
            // Hapus semua item dalam cart ini
            $cart->items()->delete();
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    // ══════════════════════════════════════════════════════
    // HELPER — Pastikan cart item milik user yang login
    // ══════════════════════════════════════════════════════
    private function authorizeCartItem(CartItem $cartItem): void
    {
        // Ambil cart milik user yang sedang login
        $userCart = Cart::where('user_id', auth()->id())->first();

        // Jika cart tidak ada ATAU cart item bukan milik user ini → tolak
        if (!$userCart || $cartItem->cart_id !== $userCart->id) {
            abort(403, 'Kamu tidak punya akses ke item ini.');
        }
    }
}
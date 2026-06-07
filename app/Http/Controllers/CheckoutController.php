<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Nomor WA admin (format internasional tanpa + dan spasi)
    private string $adminPhone = '6287876815066';

    // ════════════════════════════════════════════════
    // INDEX — Tampilkan halaman checkout
    // GET /checkout
    // ════════════════════════════════════════════════
     public function directCheckout(Request $request, $id)
{
    $product = Product::with(['primaryImage', 'category'])
        ->findOrFail($id);

    // ambil qty dari halaman produk
    $quantity = (int) $request->quantity;

    // minimal 1
    if ($quantity < 1) {
        $quantity = 1;
    }

    // item checkout
    $item = new \stdClass();
    $item->product = $product;
    $item->quantity = $quantity;

    // cart palsu
    $cart = new \stdClass();
    $cart->items = collect([$item]);

    // hitung harga
    $price = $product->discount_price ?? $product->price;

    $subtotal = $price * $quantity;

    $freeShipMin = 100000;

    $shippingCost = $subtotal >= $freeShipMin ? 0 : 15000;

    $total = $subtotal + $shippingCost;

    $itemCount = $quantity;

    return view('checkout.index', compact(
        'cart',
        'subtotal',
        'shippingCost',
        'total',
        'itemCount',
        'freeShipMin'
    ));
}
    public function index()
    {
        // Ambil cart beserta semua item-nya
        $cart = Cart::where('user_id', auth()->id())
            ->with([
                'items.product.primaryImage',
                'items.product.category',
            ])
            ->first();

        // Kalau cart kosong, paksa kembali ke halaman cart
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Keranjang masih kosong! Tambahkan produk dulu sebelum checkout.');
        }

        // Hitung total harga
        $subtotal = $cart->items->sum(function ($item) {
            $price = $item->product->discount_price ?? $item->product->price;
            return $price * $item->quantity;
        });

        $freeShipMin  = 100000; // Gratis ongkir minimal Rp 100.000
        $shippingCost = $subtotal >= $freeShipMin ? 0 : 15000;
        $total        = $subtotal + $shippingCost;
        $itemCount    = $cart->items->sum('quantity');

        return view('checkout.index', compact(
            'cart', 'subtotal', 'shippingCost', 'total', 'itemCount', 'freeShipMin'
        ));
    }

    // ════════════════════════════════════════════════
    // PROCESS — Proses checkout, simpan order ke DB
    // POST /checkout
    // ════════════════════════════════════════════════
    public function process(Request $request)
    {
        // LANGKAH 1: Validasi form input
        $request->validate([
            'buyer_name'       => 'required|string|min:2|max:100',
            'buyer_phone'      => 'required|string|min:9|max:15',
            'shipping_address' => 'required|string|min:10|max:500',
            'notes'            => 'nullable|string|max:300',
        ], [
            'buyer_name.required'       => 'Nama lengkap wajib diisi.',
            'buyer_name.min'            => 'Nama minimal 2 karakter.',
            'buyer_phone.required'      => 'Nomor WhatsApp wajib diisi.',
            'buyer_phone.min'           => 'Nomor WhatsApp tidak valid.',
            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.min'      => 'Alamat terlalu singkat, tulis lebih lengkap.',
        ]);

        // LANGKAH 2: Ambil cart dari database
if (!$request->filled('direct_product_id')) {

    $cart = Cart::where('user_id', auth()->id())
        ->with(['items.product'])
        ->first();

    if (!$cart || $cart->items->isEmpty()) {
        return redirect()->route('cart.index')
            ->with('error', 'Keranjang sudah kosong!');
    }
} else {

    $product = Product::findOrFail($request->direct_product_id);

    $quantity = (int) $request->direct_quantity;

    $price = $product->discount_price ?? $product->price;

    $subtotal = $price * $quantity;

    // bikin cart tiruan untuk direct checkout
    $cart = new \stdClass();

    $item = new \stdClass();
    $item->product = $product;
    $item->product_id = $product->id;
    $item->quantity = $quantity;

    $cart->items = collect([$item]);
}

            // LANGKAH 3: Hitung semua total
            $subtotal = $cart->items->sum(function ($item) {
                $price = $item->product->discount_price ?? $item->product->price;
                return $price * $item->quantity;
            });

            $shippingCost = $subtotal >= 100000 ? 0 : 15000;
            $total        = $subtotal + $shippingCost;

            // LANGKAH 4: Generate nomor order unik
            // Format: AQM-YYYYMMDD-XXXX (contoh: AQM-20240116-K7M2)
            $orderNumber = 'AQM-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // LANGKAH 5: Simpan order ke tabel orders
            $order = Order::create([
                'user_id'          => auth()->id(),
                'order_number'     => $orderNumber,
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'total'            => $total,
                'status'           => 'pending',         // menunggu konfirmasi admin
                'payment_method'   => 'whatsapp',        // custom method kita
                'payment_status'   => 'unpaid',
                'shipping_address' => $request->shipping_address,
                'notes'            => $request->notes,
            ]);

        // LANGKAH 6: Simpan order_items (snapshot produk saat order)
        // PENTING: simpan nama & harga produk saat ini,
        // bukan referensi langsung — karena harga bisa berubah!
        foreach ($cart->items as $item) {
            $price    = $item->product->discount_price ?? $item->product->price;
            $subtotal_item = $price * $item->quantity;

            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item->product_id,
                'product_name' => $item->product->name,  // snapshot nama
                'price'        => $price,                 // snapshot harga saat ini
                'quantity'     => $item->quantity,
                'subtotal'     => $subtotal_item,
            ]);
        }

        // LANGKAH 7: Bangun pesan WhatsApp
        // Load order items yang baru dibuat untuk pesan
        $orderItems = $order->items()->with('product')->get();

        $waMessage = $this->buildWhatsAppMessage(
            buyerName:   $request->buyer_name,
            buyerPhone:  $request->buyer_phone,
            address:     $request->shipping_address,
            notes:       $request->notes,
            orderNumber: $orderNumber,
            items:       $orderItems,
            subtotal:    $subtotal,
            shippingCost: $shippingCost,
            total:       $total
        );

        // LANGKAH 8: Buat URL WhatsApp
        // Format: https://wa.me/{nomor}?text={pesan_ter-encode}
        $waUrl = 'https://wa.me/' . $this->adminPhone . '?text=' . urlencode($waMessage);

        // LANGKAH 9: Kosongkan cart (konversi selesai!)
        if (!$request->filled('direct_product_id')) {
            $cart->items()->delete();
        }

        // LANGKAH 10: Simpan data sukses ke session untuk halaman success
        session([
            'checkout_success' => [
                'order_number' => $orderNumber,
                'total'        => $total,
                'subtotal'     => $subtotal,
                'shipping'     => $shippingCost,
                'item_count'   => $orderItems->count(),
                'qty_count'    => $orderItems->sum('quantity'),
                'wa_url'       => $waUrl,
                'buyer_name'   => $request->buyer_name,
            ]
        ]);

        return redirect()->route('checkout.success');
    }

    // ════════════════════════════════════════════════
    // SUCCESS — Halaman konfirmasi sukses
    // GET /checkout/success
    // ════════════════════════════════════════════════
    public function success()
    {
        // Ambil data dari session
        $checkoutData = session('checkout_success');

        // Kalau tidak ada session (misal: direct access), redirect ke home
        if (!$checkoutData) {
            return redirect()->route('home')
                ->with('info', 'Tidak ada pesanan aktif yang ditemukan.');
        }

        return view('checkout.success', compact('checkoutData'));
    }

    // ════════════════════════════════════════════════
    // PRIVATE: Bangun pesan WhatsApp yang rapi
    // ════════════════════════════════════════════════
    private function buildWhatsAppMessage(
        string  $buyerName,
        string  $buyerPhone,
        string  $address,
        ?string $notes,
        string  $orderNumber,
        mixed   $items,
        float   $subtotal,
        float   $shippingCost,
        float   $total
    ): string {
        // Format nomor WA: pastikan ada 0 atau 62 di depan
        $formattedPhone = '0' . ltrim($buyerPhone, '0');

        $lines = [];
        $lines[] = "Halo Admin Aquamerce! 👋";
        $lines[] = "";
        $lines[] = "Saya ingin konfirmasi pesanan berikut:";
        $lines[] = "";
        $lines[] = "📋 *No. Order:* {$orderNumber}";
        $lines[] = "👤 *Nama:* {$buyerName}";
        $lines[] = "📱 *No. WA:* {$formattedPhone}";
        $lines[] = "";
        $lines[] = "🛒 *Detail Pesanan:*";

        // Loop setiap item yang dipesan
        foreach ($items as $item) {
            $itemTotal = number_format($item->subtotal, 0, ',', '.');
            $lines[]   = "• {$item->product_name} × {$item->quantity} = Rp {$itemTotal}";
        }

        $lines[] = "";
        $lines[] = "💰 *Subtotal:* Rp " . number_format($subtotal, 0, ',', '.');

        if ($shippingCost > 0) {
            $lines[] = "🚚 *Ongkir:* Rp " . number_format($shippingCost, 0, ',', '.');
        } else {
            $lines[] = "🚚 *Ongkir:* GRATIS ✅";
        }

        $lines[] = "✅ *Total Pembayaran:* Rp " . number_format($total, 0, ',', '.');
        $lines[] = "";
        $lines[] = "📍 *Alamat Pengiriman:*";
        $lines[] = $address;

        if (!empty($notes)) {
            $lines[] = "";
            $lines[] = "📝 *Catatan:*";
            $lines[] = $notes;
        }

        $lines[] = "";
        $lines[] = "Mohon konfirmasi dan info pembayarannya. Terima kasih! 🙏";

        // Gabungkan semua baris dengan newline
        return implode("\n", $lines);
    }
}
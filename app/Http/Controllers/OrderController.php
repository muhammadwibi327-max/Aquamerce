<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // GET /orders — Riwayat semua order milik user
    public function index(Request $request)
    {
        $query = Order::with([
                'items.product.primaryImage'
            ])
            ->where('user_id', auth()->id())
            ->latest();

            $orders = $query->paginate(10);

            return view('orders.index', compact('orders'));

        // Filter by status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    // GET /orders/{order} — Detail satu order
    public function show(Order $order)
    {
        // Proteksi: hanya pemilik yang bisa lihat!
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Kamu tidak punya akses ke pesanan ini.');
        }

        $order->load([
            'items.product.primaryImage',
            'items.product.category',
        ]);

        // Bangun URL WA untuk tanya status ke admin
        $waMessage = implode("\n", [
            "Halo Admin Aquamerce! 👋",
            "",
            "Saya ingin menanyakan status pesanan:",
            "",
            "📋 *No. Order:* {$order->order_number}",
            "👤 *Nama:* " . auth()->user()->name,
            "📅 *Tanggal Order:* " . $order->created_at->format('d M Y'),
            "",
            "Mohon informasinya. Terima kasih! 🙏",
        ]);

        $waUrl = 'https://wa.me/6287876815066?text=' . urlencode($waMessage);

        return view('orders.show', compact('order', 'waUrl'));
    }
}
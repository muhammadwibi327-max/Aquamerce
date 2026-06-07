<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // GET /admin/orders — Daftar semua order dengan filter
    public function index(Request $request)
    {
        $query = Order::with('user')->latest();

        // ── Filter by status ──
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ── Pencarian by nomor order atau nama pembeli ──
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        // Hitung jumlah order per status untuk tab filter
        $statusCounts = Order::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.orders.index', compact('orders', 'statusCounts'));
    }

    // GET /admin/orders/{order} — Detail order
    public function show(Order $order)
    {
        // Load semua relasi yang dibutuhkan halaman detail
        $order->load([
            'user',
            'items.product.primaryImage',
            'items.product.category',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
    $request->validate([
        'status' => 'required|in:pending,diproses,dikemas,dikirim,selesai,dibatalkan',
    ], [
        'status.required' => 'Status baru harus dipilih.',
        'status.in'       => 'Status yang dipilih tidak valid.',
    ]);

    $oldStatus = $order->status_label;

    $data = [
        'status' => $request->status,
    ];

    // Jika pesanan selesai, otomatis dianggap sudah dibayar
    if ($request->status === 'selesai') {
        $data['payment_status'] = 'paid';
    }

    // Jika dibatalkan, kembalikan ke unpaid
    if ($request->status === 'dibatalkan') {
        $data['payment_status'] = 'unpaid';
    }

    $order->update([
    'status' => $request->status,
    'payment_status' => 'paid',
        ]);

    return redirect()
        ->route('admin.orders.show', $order)
        ->with(
            'success',
            "Status pesanan #{$order->order_number} berhasil diubah dari \"{$oldStatus}\" → \"{$order->status_label}\""
        );
    }
}
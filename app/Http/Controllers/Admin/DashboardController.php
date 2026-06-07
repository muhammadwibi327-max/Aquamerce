<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik utama ──
        $stats = [
            'products'   => Product::count(),
            'categories' => Category::count(),
            'orders'     => Order::count(),
            'users'      => User::where('is_admin', false)->count(),

            // Revenue dari order yang sudah selesai
            'revenue'    => Order::where('status', 'selesai')->sum('total'),

            // Breakdown per status
            'pending'    => Order::where('status', 'pending')->count(),
            'diproses'   => Order::where('status', 'diproses')->count(),
            'dikemas'    => Order::where('status', 'dikemas')->count(),
            'dikirim'    => Order::where('status', 'dikirim')->count(),
            'selesai'    => Order::where('status', 'selesai')->count(),
            'dibatalkan' => Order::where('status', 'dibatalkan')->count(),
        ];

        // ── 8 Order terbaru ──
        $recentOrders = Order::with('user')
            ->latest()
            ->take(8)
            ->get();

        // ── Order yang butuh perhatian (pending) ──
        $pendingOrders = Order::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingOrders'));
    }
}
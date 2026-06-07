@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')

{{-- Page Header --}}
<div class="flex items-start justify-between mb-5">
    <div>
        <h1 class="text-xl font-extrabold text-gray-900">Dashboard</h1>
        <p class="text-sm text-gray-400 mt-1">Selamat datang! Berikut ringkasan Aquamerce hari ini.</p>
    </div>
<a href="{{ route('admin.orders.index') }}"
   class="inline-flex items-center gap-2 bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-emerald-800 hover:shadow-lg transition-all duration-300">

    {{-- ICON PESANAN --}}
    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-5 h-5"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.8"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5.4 5M7 13l-1.293 1.293A1 1 0 006.414 16H19m-9 4a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />

    </svg>

    Kelola Pesanan

</a>
</div>

{{-- ── STATS ROW 1 (4 kartu utama) ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-4">

    @foreach([

        [
            'icon' => '
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />
                </svg>
            ',
            'val'=>$stats['products'],
            'label'=>'Total Produk',
            'bg'=>'bg-emerald-50',
            'trend'=>'Aktif di toko'
        ],

        [
            'icon' => '
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4m1.6 8L5.4 5M7 13l-1.293 1.293A1 1 0 006.414 16H19m-9 4a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                </svg>
            ',
            'val'=>$stats['orders'],
            'label'=>'Total Pesanan',
            'bg'=>'bg-blue-50',
            'trend'=>$stats['pending'].' perlu dikonfirmasi'
        ],
        [
            'icon' => '
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5V4H2v16h5m10 0v-2a4 4 0 00-8 0v2m8 0H9m4-10a4 4 0 100-8 4 4 0 000 8z" />
                </svg>
            ',
            'val'=>$stats['users'],
            'label'=>'Total Pembeli',
            'bg'=>'bg-purple-50',
            'trend'=>'Pengguna terdaftar'
        ],
        [
            'icon' => '
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h10M7 11h6m-8 8h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            ',
            'val'=>$stats['categories'],
            'label'=>'Total Kategori',
            'bg'=>'bg-amber-50',
            'trend'=>'Kategori aktif'
        ],
    ] as $stat)
        <div class="bg-white border border-gray-200 rounded-2xl p-5 flex items-center gap-4 hover:shadow-md hover:-translate-y-1 transition-all duration-300">
            {{-- ICON --}}
            <div class="w-12 h-12 rounded-2xl {{ $stat['bg'] }} flex items-center justify-center flex-shrink-0 shadow-sm">
                {!! $stat['icon'] !!}
            </div>
            {{-- CONTENT --}}
            <div>
                <p class="text-2xl font-extrabold text-gray-900 leading-none">
                    {{ number_format($stat['val']) }}
                </p>
                <p class="text-xs text-gray-500 mt-1">
                    {{ $stat['label'] }}
                </p>
                <p class="text-[10px] text-emerald-600 font-semibold mt-1">
                    {{ $stat['trend'] }}
                </p>
            </div>
        </div>
    @endforeach
</div>

{{-- ── STATS ROW 2 (revenue + breakdown status) ── --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-5">
    {{-- Revenue --}}
    <div class="bg-gradient-to-br from-emerald-700 to-emerald-600 rounded-2xl p-5 col-span-2 lg:col-span-1 text-white">
        <p class="text-xs font-semibold text-emerald-200 uppercase tracking-wide mb-2">Total Revenue</p>
        <p class="text-xl font-extrabold leading-tight">
            Rp {{ number_format($stats['revenue'], 0, ',', '.') }}
        </p>
        <p class="text-xs text-emerald-300 mt-1">Dari {{ $stats['selesai'] }} pesanan selesai</p>
    </div>

{{-- Status breakdown --}}
@foreach([

    [
        '
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-amber-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        ',
        $stats['pending'],
        'Pending',
        'text-amber-600'
    ],

    [
        '
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-blue-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M9.75 3v2.25M14.25 3v2.25M4.5 8.25h15M6.75 21h10.5A2.25 2.25 0 0019.5 18.75V8.25A2.25 2.25 0 0017.25 6H6.75A2.25 2.25 0 004.5 8.25v10.5A2.25 2.25 0 006.75 21z" />
        </svg>
        ',
        $stats['diproses'],
        'Diproses',
        'text-blue-600'
    ],

    [
        '
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-sky-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M8.25 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3zm7.5 0a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" />

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M3 4.5h13.5v9H6.621a1.5 1.5 0 01-1.415-.986L3 6.75V4.5zm13.5 3h2.379a1.5 1.5 0 011.415.986L21 12.75v.75h-4.5V7.5z" />
        </svg>
        ',
        $stats['dikirim'],
        'Dikirim',
        'text-sky-600'
    ],

    [
        '
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 text-emerald-500"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M9 12.75L11.25 15 15 9.75m6 2.25a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        ',
        $stats['selesai'],
        'Selesai',
        'text-emerald-600'
    ],

] as [$icon, $val, $label, $color])
        <div class="bg-white border border-gray-200 rounded-2xl p-4 flex items-center justify-between">
            <div>
                <p class="text-xl font-extrabold {{ $color }}">{{ $val }}</p>
                <p class="text-xs text-gray-500 mt-1">{!! $icon !!} {{ $label }}</p>
            </div>
            <a href="{{ route('admin.orders.index', ['status' => strtolower($label)]) }}"
               class="text-xs text-gray-400 hover:text-emerald-700 transition-colors">Lihat →</a>
        </div>
    @endforeach
</div>

{{-- ── ORDER PENDING (butuh perhatian!) ── --}}
@if($pendingOrders->count() > 0)
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-5">
        <div class="flex items-center gap-2 mb-3">
            {{-- ICON --}}
            <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-4 h-4 text-amber-600"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            {{-- TEXT --}}
            <p class="font-bold text-amber-800 text-sm">
                {{ $pendingOrders->count() }} Pesanan Menunggu Konfirmasi
            </p>
            {{-- LINK --}}
            <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
            class="ml-auto text-xs text-amber-700 font-semibold hover:text-amber-900 hover:underline transition">
                Lihat Semua →
            </a>
        </div>
        <div class="space-y-2">
            @foreach($pendingOrders as $order)
                <div class="flex items-center justify-between bg-white rounded-xl px-4 py-2.5 text-sm">
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-bold text-gray-900 text-xs">{{ $order->order_number }}</span>
                        <span class="text-gray-500">{{ $order->user->name ?? 'Guest' }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-gray-900">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        <a href="{{ route('admin.orders.show', $order) }}"
                           class="text-xs bg-emerald-700 text-white px-3 py-1.5 rounded-lg hover:bg-emerald-800 transition-colors">
                            Proses →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

{{-- ── RECENT ORDERS TABLE ── --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <span class="font-bold text-gray-900 text-sm">Pesanan Terbaru</span>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full ml-2">{{ $recentOrders->count() }} pesanan</span>
        </div>
        <a href="{{ route('admin.orders.index') }}"
           class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors">
            Lihat Semua →
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pembeli</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-mono font-bold text-gray-900 text-xs">{{ $order->order_number }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-sm text-gray-700">{{ $order->user->name ?? '—' }}</td>
                        <td class="px-5 py-3.5 font-bold text-sm text-gray-900">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-1 rounded-full border {{ $order->status_class }}">
                                {{ $order->status_emoji }} {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            <a href="{{ route('admin.orders.show', $order) }}"
                               class="text-xs bg-gray-100 text-gray-700 px-3 py-1.5 rounded-lg hover:bg-gray-200 transition-colors font-medium">
                                Detail →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-gray-400 text-sm">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
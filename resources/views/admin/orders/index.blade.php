@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('breadcrumb', 'Pesanan')

@section('content')

<div class="flex items-start justify-between mb-5">
    <div>
        <h1 class="text-xl font-extrabold text-gray-900">Manajemen Pesanan</h1>
        <p class="text-sm text-gray-400 mt-1">Kelola dan perbarui status semua pesanan masuk</p>
    </div>
</div>

{{-- Filter Status Pesanan --}}
@php
    $tabs = [
        ''           => 'Semua',
        'pending'    => 'Pending',
        'diproses'   => 'Diproses',
        'dikemas'    => 'Dikemas',
        'dikirim'    => 'Dikirim',
        'selesai'    => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    $activeStatus = request('status', '');
@endphp

<div class="flex items-center gap-2 overflow-x-auto pb-1 mb-5">

    @foreach($tabs as $status => $label)

        @php
            $count = $status
                ? ($statusCounts[$status] ?? 0)
                : array_sum($statusCounts);
        @endphp

        <a href="{{ route('admin.orders.index', array_merge(
                request()->except(['status', 'page']),
                $status ? ['status' => $status] : []
            )) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
           {{ $activeStatus === $status
                ? 'bg-emerald-600 text-white shadow-sm'
                : 'bg-white border border-gray-200 text-gray-600 hover:border-emerald-300 hover:text-emerald-600'
           }}">

            <span>{{ $label }}</span>

            <span class="inline-flex items-center justify-center min-w-[22px] h-5 px-1.5 rounded-full text-[11px] font-semibold
                {{ $activeStatus === $status
                    ? 'bg-white/20 text-white'
                    : 'bg-gray-100 text-gray-600'
                }}">
                {{ $count }}
            </span>

        </a>

    @endforeach

</div>

            {{-- SEARCH --}}
            <form method="GET" action="{{ route('admin.orders.index') }}" class="flex items-center gap-3 mb-4">

                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif

                <div class="flex items-center gap-2 flex-1 max-w-sm">

                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari no. order atau nama pembeli..."
                        class="w-full bg-transparent border-0 p-0 text-sm text-gray-700 placeholder:text-gray-400 focus:ring-0 focus:outline-none">

                </div>

                <button type="submit"
                        class="bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-emerald-800 transition-colors">
                    Cari
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.orders.index') }}"
                    class="bg-gray-100 text-gray-600 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition-colors">
                        Reset
                    </a>
                @endif

            </form>

{{-- ── ORDERS TABLE ── --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <span class="font-bold text-gray-900 text-sm">Daftar Pesanan</span>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full ml-2">{{ $orders->total() }} pesanan</span>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">No. Order</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pembeli</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Item</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total</th>
                    <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-mono font-bold text-xs text-gray-900">{{ $order->order_number }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->created_at->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            <p class="text-sm font-semibold text-gray-900">{{ $order->user->name ?? '—' }}</p>
                            <p class="text-[10px] text-gray-400 mt-0.5">{{ $order->user->email ?? '' }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-sm text-gray-600">
                            {{ $order->items->count() }} item
                        </td>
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
                               class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg hover:bg-amber-100 transition-colors font-semibold">
                                 Detail
                            </a>
                        </td>
                    </tr>
                @empty
                   <tr>
                        <td colspan="6" class="px-5 py-16 text-center">

                            <div class="flex flex-col items-center">

                                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">
                                    <i data-lucide="search-x" class="w-8 h-8 text-gray-400"></i>
                                </div>

                                <h3 class="text-sm font-semibold text-gray-700">
                                    Tidak ada pesanan ditemukan
                                </h3>

                                <p class="text-xs text-gray-500 mt-1">
                                    Coba ubah kata kunci pencarian atau reset filter.
                                </p>

                                <a href="{{ route('admin.orders.index') }}"
                                class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-emerald-600 hover:text-emerald-700">
                                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                    Reset Filter
                                </a>

                            </div>

                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($orders->hasPages())
        <div class="px-5 py-3 border-t border-gray-100 flex items-center justify-between">
            <p class="text-xs text-gray-400">
                Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }}
            </p>
            {{ $orders->links() }}
        </div>
    @endif
</div>

@endsection
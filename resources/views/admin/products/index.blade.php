@extends('admin.layouts.app')

@section('title', 'Manajemen Produk')
@section('breadcrumb')
    <span class="text-gray-900 font-medium">Produk</span>
@endsection

@section('content')

{{-- Page Header --}}
<div class="flex items-start justify-between mb-5">
    <div>
        <h1 class="text-xl font-extrabold text-gray-900">Manajemen Produk</h1>
        <p class="text-sm text-gray-400 mt-1">Kelola seluruh katalog produk Aquamerce</p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="inline-flex items-center gap-2 bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-emerald-800 transition-all hover:-translate-y-0.5 shadow-sm hover:shadow-md">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Produk
    </a>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-5">
@foreach([

    [
        'icon' => '
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-emerald-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />
            </svg>
        ',
        'val' => $stats['total'],
        'label' => 'Total Produk',
        'bg' => 'bg-emerald-50',
        'trend' => ''
    ],

    [
        'icon' => '
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-blue-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M9 12.75L11.25 15 15 9.75m6 2.25a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        ',
        'val' => $stats['active'],
        'label' => 'Produk Aktif',
        'bg' => 'bg-blue-50',
        'trend' => ''
    ],

    [
        'icon' => '
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-amber-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        ',
        'val' => $stats['low_stock'],
        'label' => 'Stok Rendah',
        'bg' => 'bg-amber-50',
        'trend' => 'Perlu restock'
    ],

    [
        'icon' => '
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-6 h-6 text-red-600"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M6 18L18 6M6 6l12 12" />
            </svg>
        ',
        'val' => $stats['out_stock'],
        'label' => 'Stok Habis',
        'bg' => 'bg-red-50',
        'trend' => ''
    ],

] as $stat)
    <div class="bg-white border border-gray-200 rounded-2xl p-4 flex items-center gap-3 hover:shadow-sm transition-shadow">
        <div class="w-11 h-11 rounded-xl {{ $stat['bg'] }} flex items-center justify-center text-xl flex-shrink-0">
            {!! $stat['icon'] !!}
        </div>
        <div>
            <p class="text-2xl font-extrabold text-gray-900 leading-none">{{ $stat['val'] }}</p>
            <p class="text-xs text-gray-500 mt-1">{{ $stat['label'] }}</p>
            @if($stat['trend'])
                <p class="text-[10px] text-amber-600 font-semibold mt-0.5">{{ $stat['trend'] }}</p>
            @endif
        </div>
    </div>
    @endforeach
</div>

{{-- Table Card --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">

                {{-- Filter Row --}}
            <form method="GET" class="flex items-center gap-3 p-4 border-b border-gray-100">

               {{-- Search --}}
                <div class="flex items-center gap-2 flex-1 max-w-xs">

                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama produk..."
                        class="w-full border-0 bg-transparent p-0 m-0 text-sm text-gray-700 placeholder:text-gray-400 focus:ring-0 focus:outline-none shadow-none"
                    >

                </div>

                {{-- Kategori --}}
                <select name="category"
                        onchange="this.form.submit()"
                        class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-600 outline-none focus:border-emerald-400 transition-colors">

                    <option value="">Semua Kategori</option>

                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach

                </select>

                {{-- Status --}}
                <select name="status"
                        onchange="this.form.submit()"
                        class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2.5 text-sm text-gray-600 outline-none focus:border-emerald-400 transition-colors">

                    <option value="">Semua Status</option>

                    <option value="1"
                        {{ request('status') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ request('status') == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>

                </select>

                {{-- Tombol Search --}}
                <button type="submit"
                        class="px-4 py-2.5 bg-emerald-600 text-white rounded-xl text-sm font-medium hover:bg-emerald-700 transition">
                    Cari
                </button>

                {{-- Total --}}
                <div class="ml-auto text-sm text-gray-400">
                    {{ $products->total() }} produk
                </div>

            </form>

    {{-- Table --}}
    <div class="overflow-x-auto relative z-0 max-w-full">
        <table class="w-full table-auto">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Harga</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    {{-- Produk --}}
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center overflow-hidden flex-shrink-0">
                                @if($product->primaryImage)
                                    <img src="{{ asset('storage/'.$product->primaryImage->image_path) }}"
                                         class="w-full h-full object-cover" alt="">
                                @else
                                    <span class="text-gray-300 text-xl">📦</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $product->name }}</p>
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $product->slug }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Kategori --}}
                    <td class="px-4 py-3.5 text-sm text-gray-600">
                        {{ $product->category->name ?? '—' }}
                    </td>

                    {{-- Harga --}}
                    <td class="px-4 py-3.5">
                        <p class="font-bold text-sm text-gray-900">Rp {{ number_format($product->active_price, 0, ',', '.') }}</p>
                        @if($product->hasDiscount())
                            <p class="text-xs text-gray-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        @endif
                    </td>

                    {{-- Stok --}}
                    <td class="px-4 py-3.5">
                        @if($product->stock == 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                Habis
                            </span>
                        @elseif($product->stock <= 5)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                                Stok Rendah ({{ $product->stock }})
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                {{ $product->stock }}
                            </span>
                        @endif
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3.5">
                        <div class="flex flex-wrap gap-1.5">
                            @if($product->is_active)
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 inline-block"></span>Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold bg-gray-100 text-gray-500 px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span>Nonaktif
                                </span>
                            @endif
                            @if($product->is_featured)
                                <span class="text-[11px] font-semibold bg-amber-50 text-amber-700 px-2.5 py-1 rounded-full">★ Featured</span>
                            @endif
                        </div>
                    </td>

                            {{-- Aksi --}}
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-2">

                            {{-- Edit --}}
                            <a href="{{ route('admin.products.edit', $product) }}"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold
                                    bg-amber-50 text-amber-700 border border-amber-200
                                    px-3 py-1.5 rounded-lg hover:bg-amber-100 transition-colors">

                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('admin.products.destroy', $product) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus produk \'{{ $product->name }}\'? Tindakan ini tidak bisa dibatalkan.')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold
                                            bg-red-50 text-red-700 border border-red-200
                                            px-3 py-1.5 rounded-lg hover:bg-red-100 transition-colors">

                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    Hapus
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-16 text-center text-gray-400">
                        <p class="text-3xl mb-3">📦</p>
                        <p class="text-sm font-medium">Belum ada produk.</p>
                        <a href="{{ route('admin.products.create') }}" class="text-emerald-600 text-sm font-semibold mt-2 inline-block hover:underline">+ Tambah produk pertama</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($products->hasPages())
    <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk
        </p>
        {{ $products->links() }}
    </div>
    @endif
</div>

@endsection
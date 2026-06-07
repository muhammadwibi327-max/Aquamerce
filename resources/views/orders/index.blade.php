@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')

<div class="min-h-screen bg-gradient-to-b from-emerald-50 to-white">
    <div class="max-w-7xl mx-auto px-4 py-8">

        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Pesanan Saya
                </h1>
                <p class="text-sm text-gray-500">Kelola dan pantau status pesanan Anda</p>
            </div>
        </div>

        @if($orders->count())

            <div class="space-y-5">

                @foreach($orders as $order)

                    <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm hover:shadow-lg transition-all duration-300 p-6">

                        {{-- Header Order --}}
                        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="font-bold text-lg text-gray-900">
                                        Order #{{ $order->id }}
                                    </h2>

                                    <p class="text-sm text-gray-500 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $order->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-left md:text-right">

                                <p class="font-bold text-xl text-emerald-600">
                                   Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                                </p>

                                @php
                                    $statusColors = [
                                        'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'diproses' => 'bg-blue-100 text-blue-700 border-blue-200',
                                        'dikirim' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                        'selesai' => 'bg-teal-100 text-teal-700 border-teal-200',
                                        'dibatalkan' => 'bg-red-100 text-red-700 border-red-200',
                                    ];
                                    $statusClass = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                                @endphp

                                <span class="inline-block mt-1 text-sm px-4 py-1.5 rounded-full border {{ $statusClass }} font-medium">
                                    {{ ucfirst($order->status) }}
                                </span>

                            </div>

                        </div>

                        {{-- Produk --}}
                        @if($order->items->count())

                            <div class="mt-5 border-t border-emerald-100 pt-5 space-y-3">

                                @foreach($order->items as $item)

                                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-emerald-50/50 transition-colors duration-200">

                                        <div class="relative">
                                            <img
                                                src="{{ $item->product->primaryImage
                                                    ? asset('storage/' . $item->product->primaryImage->image_path)
                                                    : asset('images/no-image.png') }}"
                                                alt="{{ $item->product->name }}"
                                                class="w-16 h-16 rounded-xl object-cover border border-emerald-100 shadow-sm">
                                            <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-emerald-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
                                                {{ $item->quantity }}
                                            </div>
                                        </div>

                                        <div class="flex-1">

                                            <h3 class="font-semibold text-gray-800">
                                                {{ $item->product->name }}
                                            </h3>

                                            <p class="text-sm text-gray-500">
                                                Qty: {{ $item->quantity }}
                                            </p>

                                        </div>

                                        <div class="text-right">


                                                <p class="font-semibold text-gray-800">
                                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                                </p>
                                                @if($order->status == 'selesai')
                                                    <a href="{{ route('testimonials.create', $order->id) }}"
                                                    class="inline-flex mt-2 px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                                                        Beri Testimoni
                                                    </a>

                                                @endif

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        @endif

                        {{-- Tombol Chat Admin --}}
                        @if(in_array($order->status, ['pending', 'diproses']))

                            <div class="mt-5 pt-4 border-t border-emerald-100 flex justify-end">

                                <a href="https://wa.me/6287876815066?text=Halo Admin, saya ingin menanyakan status pesanan Order%20%23{{ $order->id }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-sm font-semibold hover:from-emerald-700 hover:to-teal-700 transition-all duration-300 shadow-md shadow-emerald-500/20 hover:shadow-lg hover:shadow-emerald-500/30">

                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="w-4 h-4"
                                         fill="currentColor"
                                         viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.198.297-.768.967-.94 1.164-.173.198-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.496.099-.198.05-.372-.025-.521-.075-.149-.669-1.612-.916-2.206-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.273.297-1.04 1.016-1.04 2.479s1.065 2.875 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.262.489 1.693.626.711.226 1.358.194 1.87.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                    </svg>

                                    Hubungi Admin

                                </a>

                            </div>

                        @endif

                    </div>

                @endforeach

            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>

        @else

            <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-16 text-center">

                <div class="w-24 h-24 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    Belum Ada Pesanan
                </h2>

                <p class="text-gray-500 mb-6">
                    Kamu belum melakukan checkout ikan hias.
                </p>

                <a href="#" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-700 transition-all duration-300 shadow-lg shadow-emerald-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Mulai Belanja
                </a>

            </div>

        @endif

    </div>
</div>

@endsection
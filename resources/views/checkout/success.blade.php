@extends('layouts.app')

@section('title', 'Pesanan Berhasil!')

@section('content')

<div class="max-w-lg mx-auto px-4 py-16 text-center">

    {{-- Animasi Checkmark --}}
    <div class="mb-8">
        <div class="w-24 h-24 bg-emerald-100 rounded-full flex items-center justify-center mx-auto
                    animate-bounce" style="animation: pop .6s cubic-bezier(.34,1.56,.64,1) both">
            <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div class="flex justify-center gap-2 mt-4 text-2xl">
            
        </div>
    </div>

    <h1 class="text-3xl font-extrabold text-gray-900 mb-3">
        Pesanan Berhasil Dibuat!
    </h1>
    <p class="text-gray-500 text-base leading-relaxed mb-8">
        Terima kasih, <strong class="text-gray-800">{{ $checkoutData['buyer_name'] }}</strong>!
        Pesananmu sudah tersimpan. Sekarang hubungi admin via WhatsApp untuk konfirmasi pembayaran.
    </p>


                {{-- Redirect WhatsApp --}}
    <div class="bg-gradient-to-br from-green-50 to-emerald-50 border border-green-200 rounded-2xl p-6 mb-6"
         x-data="{ count: 5, done: false }"
         x-init="
             const t = setInterval(() => {
                 count--;
                 if (count <= 0) {
                     clearInterval(t);
                     done = true;
                     window.open('{{ $checkoutData['wa_url'] }}', '_blank');
                 }
             }, 1000)
         ">

        <p class="text-sm font-bold text-green-800 mb-1"> Mengarahkan ke WhatsApp Admin...</p>
        <p class="text-xs text-green-700 mb-4">Pesan sudah otomatis terisi. Tinggal klik <strong>Kirim</strong> di WhatsApp!</p>

        {{-- Countdown --}}
            <div class="mb-4 flex justify-center">
                <div class="w-20 h-20 rounded-full bg-emerald-50
                            flex items-center justify-center
                            border border-emerald-100 shadow-sm">
<template x-if="done">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-10 h-10 text-emerald-600"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.8"
              d="M9 17h6"/>

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.8"
              d="M17 8h1.586a1 1 0 0 1 .707.293l2.414 2.414a1 1 0 0 1 .293.707V17a1 1 0 0 1-1 1h-1"/>

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.8"
              d="M5 18H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h13a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-1"/>

        <circle cx="7" cy="18" r="2"/>
        <circle cx="17" cy="18" r="2"/>

    </svg>

</template>
                    <template x-if="!done">
                        <span class="text-3xl font-extrabold text-emerald-700"
                            x-text="count"></span>
                    </template>
                </div>
            </div>

        {{-- Tombol WA --}}
        <a href="{{ $checkoutData['wa_url'] }}"
           target="_blank"
           class="flex items-center justify-center gap-2.5 w-full bg-[#25D366] hover:bg-[#128C7E] text-white
                  py-4 rounded-2xl font-extrabold text-base
                  transition-all duration-200 hover:-translate-y-0.5 shadow-md hover:shadow-xl">
            <svg class="w-6 h-6 flex-shrink-0" fill="white" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Buka WhatsApp Sekarang
        </a>
        <p class="text-xs text-green-700 mt-2">
            Jika tidak otomatis terbuka, klik tombol di atas ↑
        </p>
    </div>


    {{-- Kotak Nomor Order --}}
    <div class="bg-white border-2 border-emerald-100 rounded-2xl p-6 mb-6 text-left">
        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Nomor Pesanan</p>
        <p class="text-2xl font-extrabold text-gray-900 font-mono tracking-wider">
            {{ $checkoutData['order_number'] }}
        </p>
        <div class="flex items-center gap-4 mt-3 pt-3 border-t border-gray-100">
            <div>
                <p class="text-xs text-gray-400">Total Pembayaran</p>
                <p class="font-bold text-gray-900">Rp {{ number_format($checkoutData['total'], 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Jumlah Produk</p>
                <p class="font-bold text-gray-900">{{ $checkoutData['item_count'] }} item</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Status</p>
                <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-700 text-xs font-bold px-2.5 py-1 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 inline-block"></span>
                    Menunggu Konfirmasi
                </span>
            </div>
        </div>
    </div>
    

    {{-- Yang Terjadi Selanjutnya --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-5 mb-6 text-left">
        <h2 class="font-bold text-gray-900 text-sm mb-4 flex items-center gap-2">
             Yang Terjadi Selanjutnya:
        </h2>
        <div class="space-y-4">
            @foreach(
            [
                [
                    '1',
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4-.8L3 20l1.2-3.2A7.963 7.963 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>',
                    'Chat Admin via WhatsApp',
                    'Kirim pesan yang sudah otomatis terisi ke admin Aquamerce'
                ],

                [
                    '2',
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12.75 11.25 15 15 9.75"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>',
                    'Admin Konfirmasi Pesanan',
                    'Admin akan membalas dalam 1×24 jam dengan info pembayaran'
                ],

                [
                    '3',
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.25 8.25h19.5M3 9.75h18a1.5 1.5 0 0 1 1.5 1.5v7.5a1.5 1.5 0 0 1-1.5 1.5H3a1.5 1.5 0 0 1-1.5-1.5v-7.5A1.5 1.5 0 0 1 3 9.75Z"/>
                    </svg>',
                    'Lakukan Pembayaran',
                    'Transfer ke rekening yang diberikan admin, lalu kirim bukti'
                ],

                [
                    '4',
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17l6-6m0 0H9m6 0v6"/>
                    </svg>',
                    'Pesanan Diproses & Dikirim',
                    'Admin memproses pesananmu segera setelah pembayaran dikonfirmasi'
                ],
            ]
             as [$num, $icon, $title, $sub])
                <div class="flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-50 border-2 border-emerald-100 flex items-center justify-center
                                text-xs font-extrabold text-emerald-700 flex-shrink-0 mt-0.5">
                        {{ $num }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 flex items-center gap-2">
                            {!! $icon !!}
                            <span>{{ $title }}</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5 leading-relaxed">{{ $sub }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    
    {{-- Links --}}
<div class="flex items-center justify-center gap-6 text-sm">

    {{-- Lanjut Belanja --}}
    <a href="{{ route('products.index') }}"
       class="text-emerald-700 font-semibold hover:text-emerald-800
              flex items-center gap-2 transition-colors">

        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-4 h-4"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="2">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4
                     M7 13L5.4 5M7 13l-2.293 2.293
                     c-.63.63-.184 1.707.707 1.707H17
                     m0 0a2 2 0 100 4 2 2 0 000-4
                     zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>

        </svg>

        Lanjut Belanja
    </a>

    <span class="text-gray-300">|</span>

{{-- Ke Beranda --}}
<a href="{{ url('/') }}"
   class="text-emerald-700 font-semibold hover:text-emerald-800
          flex items-center gap-1.5 transition-colors">

    <svg xmlns="http://www.w3.org/2000/svg"
         class="w-4 h-4"
         fill="none"
         viewBox="0 0 24 24"
         stroke="currentColor"
         stroke-width="2">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              d="M3 10.5L12 3l9 7.5
                 M5 9.5V21h14V9.5
                 M9 21v-6h6v6"/>

    </svg>

    Ke Beranda
</a>

</div>
</div>

@push('styles')
<style>
@keyframes pop {
    from { transform: scale(0); opacity: 0; }
    to   { transform: scale(1); opacity: 1; }
}
</style>
@endpush

@endsection
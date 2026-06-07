@extends('layouts.app')

@section('title', 'Retur & Refund')

@section('content')

{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-emerald-600 via-emerald-700 to-teal-800 py-24">
    <div class="max-w-6xl mx-auto px-6 text-center text-white">
        <span class="inline-flex px-4 py-2 rounded-full bg-white/20 backdrop-blur text-sm font-semibold">
            🛡️ Garansi Kepuasan Pelanggan
        </span>

        <h1 class="mt-6 text-5xl font-extrabold">
            Retur & Refund
        </h1>

        <p class="mt-6 text-lg text-emerald-50 max-w-3xl mx-auto">
            Setiap pembelian ikan hias di Aquamerce dilindungi kebijakan retur
            dan refund untuk memberikan pengalaman belanja yang aman,
            nyaman, dan terpercaya.
        </p>
    </div>
</section>

{{-- Benefit --}}
<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold text-gray-900">
                Perlindungan yang Anda Dapatkan
            </h2>
            <p class="text-gray-600 mt-3">
                Belanja dengan tenang karena setiap transaksi mendapatkan perlindungan khusus.
            </p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">

            <div class="bg-white rounded-3xl p-8 shadow-sm border">
                <div class="text-5xl mb-5">🐟</div>

                <h3 class="text-xl font-bold mb-4">
                    Garansi Dead on Arrival (DoA)
                </h3>

                <ul class="space-y-3 text-gray-600">
                    <li>✓ Refund jika ikan mati saat paket dibuka.</li>
                    <li>✓ Penggantian ikan baru sesuai ketersediaan.</li>
                    <li>✓ Klaim mudah dengan video unboxing.</li>
                </ul>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm border">
                <div class="text-5xl mb-5">✅</div>

                <h3 class="text-xl font-bold mb-4">
                    Kualitas Sesuai Deskripsi
                </h3>

                <ul class="space-y-3 text-gray-600">
                    <li>✓ Jenis ikan sesuai pesanan.</li>
                    <li>✓ Ukuran dan warna sesuai deskripsi.</li>
                    <li>✓ Perlindungan jika terjadi kesalahan pengiriman.</li>
                </ul>
            </div>

            <div class="bg-white rounded-3xl p-8 shadow-sm border">
                <div class="text-5xl mb-5">🚚</div>

                <h3 class="text-xl font-bold mb-4">
                    Pengiriman Aman
                </h3>

                <ul class="space-y-3 text-gray-600">
                    <li>✓ Oksigen murni dan double packing.</li>
                    <li>✓ Pengemasan standar ikan hias.</li>
                    <li>✓ Didukung ekspedisi terpercaya.</li>
                </ul>
            </div>

        </div>

    </div>
</section>

{{-- Cara Klaim --}}
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">

        <div class="text-center mb-14">
            <h2 class="text-3xl font-bold">
                Cara Mengajukan Klaim
            </h2>
        </div>

        <div class="grid md:grid-cols-4 gap-8">

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto font-bold text-xl">
                    1
                </div>
                <h3 class="mt-4 font-bold">Rekam Unboxing</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Rekam video sejak paket masih tersegel.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto font-bold text-xl">
                    2
                </div>
                <h3 class="mt-4 font-bold">Dokumentasikan</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Ambil foto dan video kondisi ikan.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto font-bold text-xl">
                    3
                </div>
                <h3 class="mt-4 font-bold">Hubungi Admin</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Kirim bukti melalui WhatsApp.
                </p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto font-bold text-xl">
                    4
                </div>
                <h3 class="mt-4 font-bold">Proses Klaim</h3>
                <p class="text-gray-500 text-sm mt-2">
                    Tim kami akan memverifikasi klaim Anda.
                </p>
            </div>

        </div>

    </div>
</section>

{{-- Syarat --}}
<section class="py-20 bg-slate-50">
    <div class="max-w-4xl mx-auto px-6">

        <div class="bg-white rounded-3xl border shadow-sm p-10">

            <h2 class="text-2xl font-bold mb-6">
                Syarat & Ketentuan Klaim
            </h2>

            <ul class="space-y-4 text-gray-600">
                <li>✓ Klaim maksimal 1 x 24 jam setelah paket diterima.</li>
                <li>✓ Wajib menyertakan video unboxing tanpa jeda.</li>
                <li>✓ Wajib menyertakan foto kondisi ikan.</li>
                <li>✓ Wajib menyertakan nomor pesanan.</li>
                <li>✓ Video yang diedit atau terputus tidak dapat diproses.</li>
                <li>✓ Klaim di luar batas waktu tidak dapat diproses.</li>
            </ul>

        </div>

    </div>
</section>

@endsection
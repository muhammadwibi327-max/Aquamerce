<x-guest-layout>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-900 via-teal-800 to-cyan-900 px-4 py-10">

    {{-- Background Blur --}}
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-72 h-72 bg-cyan-400/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-20 w-72 h-72 bg-emerald-400/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-5xl grid lg:grid-cols-2 bg-white/10 backdrop-blur-xl border border-white/20 rounded-[32px] overflow-hidden shadow-2xl">

        {{-- LEFT --}}
        <div class="hidden lg:flex flex-col justify-center p-12 text-white">

            <span class="inline-flex w-fit px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm font-medium mb-6">
                 Premium Ornamental Fish Store
            </span>

            <h1 class="text-5xl font-extrabold leading-tight">
                Bergabung
                <span class="text-cyan-300">
                    Bersama
                </span>
                Komunitas Pecinta Ikan Hias
            </h1>

            <p class="mt-6 text-white/80 text-lg leading-relaxed">
                Dapatkan akses ke ribuan ikan hias premium,
                promo eksklusif, dan pengalaman belanja yang aman.
            </p>

            <div class="grid grid-cols-3 gap-4 mt-10">

                <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                    <p class="text-3xl font-bold">1000+</p>
                    <p class="text-sm text-white/70">Produk</p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                    <p class="text-3xl font-bold">500+</p>
                    <p class="text-sm text-white/70">Pelanggan</p>
                </div>

                <div class="bg-white/10 rounded-2xl p-4 border border-white/10">
                    <p class="text-3xl font-bold">99%</p>
                    <p class="text-sm text-white/70">Kepuasan</p>
                </div>

            </div>

        </div>

        {{-- RIGHT --}}
       <div class="bg-white p-10 lg:p-14">

            <div class="max-w-lg mx-auto">

                <div class="text-center mb-8">

<div class="w-28 h-28 mx-auto mb-6">
    <img
        src="{{ asset('images/logo.png') }}"
        alt="Logo"
        class="w-full h-full object-contain">
</div>

                    <h2 class="text-3xl font-extrabold text-gray-900">
                        Buat Akun Baru
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Daftar dan mulai berbelanja ikan hias premium
                    </p>

                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">

                    @csrf

                    {{-- Nama --}}
                    <div>

                        <x-input-label
                            for="name"
                            :value="__('Nama Lengkap')" />

                        <x-text-input
                            id="name"
                            class="block mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name" />

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2" />

                    </div>

                    {{-- Email --}}
                    <div>

                        <x-input-label
                            for="email"
                            :value="__('Email')" />

                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autocomplete="username" />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2" />

                    </div>

                    {{-- Password --}}
                    <div>

                        <x-input-label
                            for="password"
                            :value="__('Password')" />

                        <x-text-input
                            id="password"
                            class="block mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password" />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2" />

                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>

                        <x-input-label
                            for="password_confirmation"
                            :value="__('Konfirmasi Password')" />

                        <x-text-input
                            id="password_confirmation"
                            class="block mt-2 w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password" />

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2" />

                    </div>

                    {{-- BUTTON --}}
                    <button
                        type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold hover:shadow-xl hover:scale-[1.02] transition-all duration-300">

                        Daftar Sekarang

                    </button>

                </form>

                <p class="text-center text-sm text-gray-500 mt-6">

                    Sudah punya akun?

                    <a href="{{ route('login') }}"
                       class="font-semibold text-emerald-600 hover:text-emerald-700">

                        Masuk

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

</x-guest-layout>
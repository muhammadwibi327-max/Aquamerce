<x-guest-layout>

    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-emerald-900 via-teal-800 to-cyan-900 px-4 py-10">

        {{-- Background Blur --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-20 w-72 h-72 bg-cyan-400/20 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-20 w-72 h-72 bg-emerald-400/20 rounded-full blur-3xl"></div>
        </div>

        <div class="relative w-full max-w-6xl grid lg:grid-cols-2 bg-white/10 backdrop-blur-xl border border-white/20 rounded-[32px] overflow-hidden shadow-2xl">

            {{-- LEFT SIDE --}}
            <div class="hidden lg:flex flex-col justify-center p-12 text-white">

                <span class="inline-flex w-fit px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm font-medium mb-6">
                     Premium Ornamental Fish Store
                </span>

                <h1 class="text-5xl font-extrabold leading-tight">
                    Temukan
                    <span class="text-cyan-300">
                        Ikan Hias
                    </span>
                    Impian Anda
                </h1>

                <p class="mt-6 text-white/80 text-lg leading-relaxed">
                    Marketplace ikan hias premium dengan kualitas terbaik,
                    pengiriman aman, dan ribuan pelanggan terpercaya.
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

            {{-- RIGHT SIDE --}}
            <div class="bg-white p-8 lg:p-12">

                <div class="max-w-md mx-auto">

                    <div class="text-center mb-8">

<div class="w-28 h-28 mx-auto mb-6">
    <img
        src="{{ asset('images/logo.png') }}"
        alt="Logo"
        class="w-full h-full object-contain">
</div>
                        <h2 class="text-3xl font-extrabold text-gray-900">
                            Selamat Datang
                        </h2>

                        <p class="text-gray-500 mt-2">
                            Masuk ke akun Anda untuk melanjutkan
                        </p>

                    </div>

                    <x-auth-session-status
                        class="mb-4"
                        :status="session('status')" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">

                        @csrf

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
                                autofocus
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
                                autocomplete="current-password" />

                            <x-input-error
                                :messages="$errors->get('password')"
                                class="mt-2" />

                        </div>

                        {{-- Remember --}}
                        <div class="flex items-center justify-between">

                            <label
                                for="remember_me"
                                class="inline-flex items-center">

                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                    name="remember">

                                <span class="ml-2 text-sm text-gray-600">
                                    Remember me
                                </span>

                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">
                                    Lupa Password?
                                </a>
                            @endif

                        </div>

                        {{-- BUTTON --}}
                        <button
                            type="submit"
                            class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold hover:shadow-xl hover:scale-[1.02] transition-all duration-300">

                            Masuk

                        </button>

                    </form>

                    <p class="text-center text-sm text-gray-500 mt-6">

                        Belum punya akun?

                        <a href="{{ route('register') }}"
                           class="font-semibold text-emerald-600 hover:text-emerald-700">
                            Daftar Sekarang
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</x-guest-layout>
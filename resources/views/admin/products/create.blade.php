@extends('admin.layouts.app')

@section('title', 'Tambah Produk')
@section('breadcrumb')
    <a href="{{ route('admin.products.index') }}" class="text-slate-500 hover:text-slate-700 transition-colors">Produk</a>
    <svg class="w-3.5 h-3.5 text-slate-300 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-slate-900 font-medium">Tambah Produk</span>
@endsection

@section('content')

<div class="max-w-7xl mx-auto">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Produk Baru</h1>
            <p class="text-sm text-slate-500 mt-1">Isi semua informasi produk sebelum menyimpan</p>
        </div>
        <a href="{{ route('admin.products.index') }}"
           class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-600 px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ═══════ KOLOM KIRI (2/3) ═══════ --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Card: Info Produk --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-slate-900 text-sm">Informasi Produk</h2>
                    </div>
                    <div class="p-6 space-y-5">

                        {{-- Nama --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Wireless Earbuds Pro Bluetooth 5.3"
                                   class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-400">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                            <p class="text-slate-400 text-xs mt-1.5">Gunakan nama yang jelas dan deskriptif</p>
                        </div>

                        {{-- Slug (auto-generated) --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                URL Slug <span class="text-slate-400 font-normal">(otomatis)</span>
                            </label>
                            <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                <span class="bg-slate-50 text-slate-400 text-sm px-4 flex items-center border-r border-slate-200 font-mono select-none">/products/</span>
                                <input type="text" name="slug" id="slug"
                                       value="{{ old('slug') }}"
                                       placeholder="otomatis dari nama"
                                       class="flex-1 px-4 py-3 text-sm text-slate-900 outline-none font-mono bg-white placeholder:text-slate-400">
                            </div>
                            <p class="text-slate-400 text-xs mt-1.5">Otomatis diisi — ubah hanya jika diperlukan</p>
                        </div>

                        {{-- Deskripsi Singkat --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi Singkat</label>
                            <textarea name="short_description" rows="2"
                                      placeholder="Tampil di kartu produk. Maks. 500 karakter."
                                      class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none placeholder:text-slate-400">{{ old('short_description') }}</textarea>
                        </div>

                        {{-- Deskripsi Lengkap --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Deskripsi Lengkap</label>
                            <textarea name="description" rows="5"
                                      placeholder="Detail produk, fitur, spesifikasi, cara penggunaan, dll..."
                                      class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-y placeholder:text-slate-400">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Harga & Stok --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-slate-900 text-sm">Harga & Stok</h2>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                            {{-- Harga Normal --}}
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Harga Normal <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                    <span class="bg-slate-50 text-slate-500 text-sm px-4 flex items-center border-r border-slate-200 font-semibold">Rp</span>
                                    <input type="number" name="price" value="{{ old('price') }}" min="0" placeholder="0"
                                           class="flex-1 px-4 py-3 text-sm text-slate-900 outline-none bg-white placeholder:text-slate-400">
                                </div>
                            </div>
                            {{-- Harga Diskon --}}
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Harga Diskon <span class="text-slate-400 text-xs font-normal">(opsional)</span>
                                </label>
                                <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                    <span class="bg-slate-50 text-slate-500 text-sm px-4 flex items-center border-r border-slate-200 font-semibold">Rp</span>
                                    <input type="number" name="discount_price" value="{{ old('discount_price') }}" min="0" placeholder="Kosongkan jika tidak ada"
                                           class="flex-1 px-4 py-3 text-sm text-slate-900 outline-none bg-white placeholder:text-slate-400">
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Stock --}}
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Stok <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                    <input type="number" name="stock" value="{{ old('stock') }}" min="0" placeholder="0"
                                           class="flex-1 px-4 py-3 text-sm text-slate-900 outline-none bg-white placeholder:text-slate-400">
                                    <span class="bg-slate-50 text-slate-500 text-sm px-4 flex items-center border-l border-slate-200 font-medium">unit</span>
                                </div>
                            </div>
                            {{-- Berat --}}
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Berat (untuk ongkir)
                                </label>
                                <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/10 transition-all">
                                    <input type="number" name="weight" value="{{ old('weight') }}" min="0" placeholder="0"
                                           class="flex-1 px-4 py-3 text-sm text-slate-900 outline-none bg-white placeholder:text-slate-400">
                                    <span class="bg-slate-50 text-slate-500 text-sm px-4 flex items-center border-l border-slate-200 font-medium">gram</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════ KOLOM KANAN (1/3) ═══════ --}}
            <div class="space-y-6">

                {{-- Card: Kategori & Status --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-slate-900 text-sm">Kategori & Status</h2>
                    </div>
                    <div class="p-6 space-y-5">

                        {{-- Kategori --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <select name="category_id"
                                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all bg-white appearance-none cursor-pointer">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Toggle: Produk Aktif --}}
                        <div class="flex items-center justify-between py-4 border-t border-slate-100">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Produk Aktif</p>
                                <p class="text-xs text-slate-500 mt-0.5">Tampil di halaman toko</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                       {{ old('is_active', '1') ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-5 peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm"></div>
                            </label>
                        </div>

                        {{-- Toggle: Produk Unggulan --}}
                        <div class="flex items-center justify-between py-4 border-t border-slate-100">
                            <div>
                                <p class="text-sm font-semibold text-slate-800">Produk Unggulan</p>
                                <p class="text-xs text-slate-500 mt-0.5">Tampil di homepage</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_featured" value="1" class="sr-only peer"
                                       {{ old('is_featured') ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:after:translate-x-5 peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all after:shadow-sm"></div>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Card: Upload Gambar --}}
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-slate-900 text-sm">Gambar Produk</h2>
                    </div>
                    <div class="p-6">

                        {{-- Preview area --}}
                        <div id="previewWrapper" class="hidden mb-4">
                            <div class="relative rounded-xl overflow-hidden border border-slate-200">
                                <img id="imagePreview" src="" alt="Preview" class="w-full h-48 object-cover">
                            </div>
                        </div>

                        {{-- Upload area --}}
                        <label for="image" class="block cursor-pointer group">
                            <div id="uploadArea"
                                 class="border-2 border-dashed border-slate-200 rounded-xl p-8 text-center hover:border-emerald-400 hover:bg-emerald-50/50 transition-all duration-200 group-hover:shadow-sm">
                                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3 group-hover:bg-emerald-100 transition-colors">
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-medium text-slate-700 group-hover:text-emerald-700 transition-colors">Klik untuk pilih gambar</p>
                                <p class="text-xs text-slate-400 mt-1">atau drag & drop file ke sini</p>
                                <span class="inline-block mt-2 text-xs text-slate-400 bg-slate-100 px-3 py-1 rounded-full">JPG, PNG, WebP — maks. 2MB</span>
                            </div>
                            <input type="file" name="image" id="image" accept="image/*" class="hidden">
                        </label>

                        @error('image')
                            <p class="text-red-500 text-xs mt-2 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="text-xs text-slate-400 mt-2">Rasio 1:1 (square) direkomendasikan untuk tampilan terbaik.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Footer / Tombol Aksi --}}
        <div class="bg-white border border-slate-200 rounded-2xl px-6 py-4 mt-6 flex items-center justify-between shadow-sm sticky bottom-4 z-10">
            <p class="text-xs text-slate-500 flex items-center gap-1">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-red-500">*</span> Kolom wajib diisi
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-slate-100 rounded-xl hover:bg-slate-200 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition-all hover:-translate-y-0.5 shadow-lg shadow-emerald-500/20 active:translate-y-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Produk
                </button>
            </div>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
// ── Auto-generate slug dari nama produk ──
document.getElementById('name').addEventListener('input', function () {
    const slug = this.value
        .toLowerCase()
        .replace(/[^\w\s-]/g, '')   // hapus karakter spesial
        .replace(/\s+/g, '-')        // spasi → tanda hubung
        .replace(/-+/g, '-')         // hapus double tanda hubung
        .trim();
    document.getElementById('slug').value = slug;
});

// ── Preview gambar sebelum upload ──
document.getElementById('image').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (event) {
        document.getElementById('imagePreview').src = event.target.result;
        document.getElementById('previewWrapper').classList.remove('hidden');
        document.getElementById('uploadArea').style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
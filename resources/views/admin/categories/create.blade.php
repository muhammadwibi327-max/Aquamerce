@extends('layouts.admin')

@section('content')

<div class="p-6 max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-2">
            <a href="{{ route('admin.categories.index') }}" class="text-slate-400 hover:text-slate-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <span class="text-slate-300">/</span>
            <span class="text-sm text-slate-500">Kategori</span>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
            Tambah Kategori
        </h1>
        <p class="text-slate-500 text-sm mt-1">
            Buat kategori baru untuk mengelompokkan produk ikan hias
        </p>
    </div>

    {{-- Form Card --}}
    <form action="{{ route('admin.categories.store') }}"
          method="POST"
          class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        @csrf

        {{-- Card Header --}}
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-slate-900 text-sm">Informasi Kategori</h2>
                <p class="text-xs text-slate-500">Isi detail kategori di bawah ini</p>
            </div>
        </div>

        {{-- Card Body --}}
        <div class="p-6 space-y-6">

            {{-- Nama Kategori --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="name"
                           id="name"
                           required
                           value="{{ old('name') }}"
                           class="w-full border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm text-slate-900 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-400"
                           placeholder="Contoh: Arwana, Cupang, Koi, Guppy">
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
                <p class="text-slate-400 text-xs mt-1.5">Nama kategori akan otomatis membuat slug URL</p>
            </div>

            {{-- Preview Slug (opsional - auto-generated) --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    URL Slug <span class="text-slate-400 font-normal">(otomatis)</span>
                </label>
                <div class="flex items-stretch border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                    <span class="text-slate-400 text-sm px-4 flex items-center border-r border-slate-200 font-mono select-none">/category/</span>
                    <input type="text"
                           id="slug-preview"
                           readonly
                           placeholder="akan-terisi-otomatis"
                           class="flex-1 px-4 py-3 text-sm text-slate-500 outline-none font-mono bg-transparent">
                </div>
            </div>

        </div>

        {{-- Card Footer --}}
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <a href="{{ route('admin.categories.index') }}"
               class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl font-semibold text-sm transition-all hover:-translate-y-0.5 shadow-lg shadow-emerald-500/20 active:translate-y-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Kategori
            </button>
        </div>

    </form>

</div>

@endsection

@push('scripts')
<script>
// Auto-generate slug preview
document.getElementById('name').addEventListener('input', function () {
    const slug = this.value
        .toLowerCase()
        .replace(/[^\w\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim();
    document.getElementById('slug-preview').value = slug;
});
</script>
@endpush
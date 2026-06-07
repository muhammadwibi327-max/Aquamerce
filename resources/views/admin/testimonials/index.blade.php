@extends('admin.layouts.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                Testimoni Pelanggan
            </h1>
            <p class="text-slate-500 mt-1 text-sm">
                Kelola, moderasi, dan publikasikan ulasan dari pelanggan Anda.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-500">
                Total: <span class="font-semibold text-slate-900">{{ $testimonials->total() }}</span> testimoni
            </span>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        @php
            $pendingCount = \App\Models\Testimonial::where('status', 'pending')->count();
            $approvedCount = \App\Models\Testimonial::where('status', 'approved')->count();
            $rejectedCount = \App\Models\Testimonial::where('status', 'rejected')->count();
        @endphp

        <a href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}" 
           class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer {{ request('status') === 'pending' ? 'ring-2 ring-amber-500 border-amber-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Pending Review</p>
                    <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.testimonials.index', ['status' => 'approved']) }}" 
           class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer {{ request('status') === 'approved' ? 'ring-2 ring-emerald-500 border-emerald-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Disetujui</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $approvedCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.testimonials.index', ['status' => 'rejected']) }}" 
           class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow cursor-pointer {{ request('status') === 'rejected' ? 'ring-2 ring-rose-500 border-rose-500' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Ditolak</p>
                    <p class="text-2xl font-bold text-rose-600 mt-1">{{ $rejectedCount }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-rose-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>

    {{-- Filter Tabs --}}
    <div class="bg-white rounded-t-xl border border-slate-200 border-b-0 px-6 pt-4">
        <div class="flex gap-6 border-b border-slate-200">
            
            <a href="{{ route('admin.testimonials.index') }}" 
               class="pb-3 px-1 text-sm font-medium transition-colors border-b-2 {{ !request('status') ? 'text-slate-900 border-slate-900' : 'text-slate-500 hover:text-slate-700 border-transparent hover:border-slate-300' }}">
                Semua Testimoni
                @if(!request('status'))
                    <span class="ml-2 px-2 py-0.5 text-xs bg-slate-100 text-slate-600 rounded-full">{{ $testimonials->total() }}</span>
                @endif
            </a>

            <a href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}" 
               class="pb-3 px-1 text-sm font-medium transition-colors border-b-2 {{ request('status') === 'pending' ? 'text-amber-700 border-amber-500' : 'text-slate-500 hover:text-slate-700 border-transparent hover:border-slate-300' }}">
                Pending
                @if($pendingCount > 0)
                    <span class="ml-2 px-2 py-0.5 text-xs {{ request('status') === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }} rounded-full">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.testimonials.index', ['status' => 'approved']) }}" 
               class="pb-3 px-1 text-sm font-medium transition-colors border-b-2 {{ request('status') === 'approved' ? 'text-emerald-700 border-emerald-500' : 'text-slate-500 hover:text-slate-700 border-transparent hover:border-slate-300' }}">
                Disetujui
                @if(request('status') === 'approved')
                    <span class="ml-2 px-2 py-0.5 text-xs bg-emerald-100 text-emerald-700 rounded-full">{{ $approvedCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.testimonials.index', ['status' => 'rejected']) }}" 
               class="pb-3 px-1 text-sm font-medium transition-colors border-b-2 {{ request('status') === 'rejected' ? 'text-rose-700 border-rose-500' : 'text-slate-500 hover:text-slate-700 border-transparent hover:border-slate-300' }}">
                Ditolak
                @if(request('status') === 'rejected')
                    <span class="ml-2 px-2 py-0.5 text-xs bg-rose-100 text-rose-700 rounded-full">{{ $rejectedCount }}</span>
                @endif
            </a>

        </div>
    </div>

    {{-- Table Card --}}
    <div class="bg-white rounded-b-xl rounded-tr-xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 font-medium uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Rating</th>
                        <th class="px-6 py-4">Komentar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Tanggal</th>
                        <th class="px-6 py-4 text-center w-40">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($testimonials as $testimonial)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        
                        {{-- Customer Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-xs font-bold text-slate-600 shrink-0">
                                    {{ strtoupper(substr($testimonial->user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="font-medium text-slate-900">
                                        {{ $testimonial->user->name }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $testimonial->user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Rating Stars --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial->rating)
                                        <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-slate-200 fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endif
                                @endfor
                                <span class="ml-1 text-xs font-medium text-slate-600">
                                    {{ $testimonial->rating }}/5
                                </span>
                            </div>
                        </td>

                        {{-- Comment --}}
                        <td class="px-6 py-4 max-w-xs">
                            <p class="text-slate-700 line-clamp-2 leading-relaxed">
                                {{ $testimonial->comment }}
                            </p>
                        </td>

                        {{-- Status Badge --}}
                        <td class="px-6 py-4">
                            @if($testimonial->status === 'approved')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Disetujui
                                </span>
                            @elseif($testimonial->status === 'rejected')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Pending
                                </span>
                            @endif
                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-4 text-center text-xs text-slate-500 whitespace-nowrap">
                            {{ $testimonial->created_at->format('d M Y') }}
                            <div class="text-slate-400">{{ $testimonial->created_at->format('H:i') }}</div>
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                @if($testimonial->status !== 'approved')
                                    <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                            class="p-2 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
                                            title="Setujui testimoni">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                @if($testimonial->status !== 'rejected')
                                    <form action="{{ route('admin.testimonials.reject', $testimonial) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                            class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-1"
                                            title="Tolak testimoni">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endif

                                <button class="p-2 rounded-lg bg-slate-50 text-slate-500 hover:bg-slate-100 hover:text-slate-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-1"
                                    title="Lihat detail"
                                    onclick="alert('Detail: {{ addslashes($testimonial->comment) }}')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-16">
                            <div class="flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                                </svg>
                                <p class="text-sm font-medium">
                                    @if(request('status'))
                                        Tidak ada testimoni {{ request('status') }}.
                                    @else
                                        Belum ada testimoni.
                                    @endif
                                </p>
                                <p class="text-xs mt-1">
                                    @if(request('status') === 'pending')
                                        Semua testimoni sudah dimoderasi.
                                    @elseif(request('status') === 'approved')
                                        Belum ada testimoni yang disetujui.
                                    @elseif(request('status') === 'rejected')
                                        Belum ada testimoni yang ditolak.
                                    @else
                                        Testimoni dari pelanggan akan muncul di sini.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($testimonials->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $testimonials->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

    {{-- Helper Text --}}
    <div class="mt-4 flex items-center gap-6 text-xs text-slate-500 px-1">
        <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            Disetujui = Ditampilkan di website
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
            Pending = Menunggu moderasi
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
            Ditolak = Tidak ditampilkan
        </div>
    </div>

</div>
@endsection
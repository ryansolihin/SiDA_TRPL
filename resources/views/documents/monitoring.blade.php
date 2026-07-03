@extends('layouts.app')

@section('title', 'Kelengkapan Dokumen')
@section('page_title', 'Kelengkapan Dokumen Akreditasi')
@section('page_subtitle', 'Monitor persentase kelengkapan berkas dokumen pendukung per kriteria LAM INFOKOM.')

@section('content')
    <!-- Progress Hero Section -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm mb-8 flex flex-col md:flex-row items-center justify-between">
        <div class="mb-6 md:mb-0 space-y-2">
            <h3 class="text-xl font-bold text-slate-900">Kemajuan Akreditasi D4 TRPL</h3>
            <p class="text-sm text-slate-500 max-w-xl">
                Setiap kategori kriteria dianggap **Lengkap (Terpenuhi)** jika memiliki minimal satu dokumen pendukung yang telah divalidasi dengan status **Diterima**.
            </p>
            <div class="flex items-center space-x-4 pt-2">
                <div class="flex items-center text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                    {{ $completedCategories }} Terpenuhi
                </div>
                <div class="flex items-center text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-md border border-rose-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400 mr-1.5"></span>
                    {{ $totalCategories - $completedCategories }} Belum Terpenuhi
                </div>
            </div>
        </div>

        <!-- Big Percent indicator -->
        <div class="flex items-center space-x-6 shrink-0">
            <div class="text-right">
                <span class="text-sm text-slate-400 font-semibold block">Kelengkapan Total</span>
                <span class="text-5xl font-black text-blue-600">{{ $completenessPercent }}%</span>
            </div>
            <div class="relative w-20 h-20 flex items-center justify-center bg-blue-50 text-blue-600 rounded-2xl shadow-inner border border-blue-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Detailed Checklist Categories grid -->
    <div class="space-y-6">
        <h4 class="text-base font-bold text-slate-900 mb-4">Daftar Pemeriksaan Kelengkapan Dokumen Kriteria</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <div class="bg-white rounded-2xl border p-6 flex flex-col justify-between shadow-sm transition-all duration-300 hover:shadow-md
                    @if($category->approved_count > 0) border-emerald-200 bg-emerald-50/5 @else border-slate-200 @endif">
                    
                    <div>
                        <!-- Header Status checklist -->
                        <div class="flex items-start justify-between pb-3 border-b border-slate-100 mb-4">
                            <div class="flex items-center space-x-2">
                                @if($category->approved_count > 0)
                                    <div class="bg-emerald-500 text-white p-1 rounded-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                @else
                                    <div class="bg-slate-200 text-slate-400 p-1 rounded-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                        </svg>
                                    </div>
                                @endif
                                <h5 class="font-bold text-slate-800 text-sm truncate max-w-[150px]" title="{{ $category->name }}">
                                    {{ $category->name }}
                                </h5>
                            </div>

                            <span class="inline-flex items-center px-2 py-0.5 rounded-full font-bold text-[9px] uppercase tracking-wider border
                                @if($category->approved_count > 0) bg-emerald-50 text-emerald-700 border-emerald-200
                                @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                {{ $category->approved_count > 0 ? 'Terpenuhi' : 'Belum Terpenuhi' }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 mb-6" title="{{ $category->description }}">
                            {{ $category->description ?? 'Tidak ada deskripsi kriteria.' }}
                        </p>
                    </div>

                    <!-- Breakdown Numbers details -->
                    <div>
                        <div class="grid grid-cols-4 gap-2 bg-slate-50 p-2.5 rounded-xl border border-slate-100 mb-4 text-center">
                            <div>
                                <span class="block text-[10px] font-semibold text-slate-400 uppercase">Total</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $category->documents_count }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-slate-400 uppercase">Setuju</span>
                                <span class="font-bold text-emerald-600 text-sm">{{ $category->approved_count }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-slate-400 uppercase">Tinjau</span>
                                <span class="font-bold text-amber-600 text-sm">{{ $category->pending_count }}</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-slate-400 uppercase">Revisi</span>
                                <span class="font-bold text-indigo-600 text-sm">{{ $category->revision_count }}</span>
                            </div>
                        </div>

                        <!-- Action to look inside -->
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400">Ditolak: <b>{{ $category->rejected_count }}</b></span>
                            <a href="{{ route('documents.index', ['category_id' => $category->id]) }}" class="inline-flex items-center text-blue-600 font-bold hover:underline">
                                Lihat berkas
                                <svg class="w-3.5 h-3.5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
@endsection

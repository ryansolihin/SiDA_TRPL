@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ringkasan')
@section('page_subtitle', 'Statistik dan kelengkapan dokumen akreditasi LAM INFOKOM.')

@section('content')
    <!-- Dashboard Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        
        <!-- Total Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center">
            <div class="p-3.5 rounded-xl bg-blue-50 text-blue-600 mr-4 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Dokumen</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</h3>
            </div>
        </div>

        <!-- Approved Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center">
            <div class="p-3.5 rounded-xl bg-emerald-50 text-emerald-600 mr-4 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Diterima</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['approved'] }}</h3>
            </div>
        </div>

        <!-- Pending Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center">
            <div class="p-3.5 rounded-xl bg-amber-50 text-amber-600 mr-4 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Menunggu</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['pending'] }}</h3>
            </div>
        </div>

        <!-- Revision Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center">
            <div class="p-3.5 rounded-xl bg-indigo-50 text-indigo-600 mr-4 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Perlu Revisi</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['revision'] }}</h3>
            </div>
        </div>

        <!-- Rejected Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex items-center">
            <div class="p-3.5 rounded-xl bg-rose-50 text-rose-600 mr-4 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Ditolak</p>
                <h3 class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['rejected'] }}</h3>
            </div>
        </div>

    </div>

    <!-- Main Dashboard Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Completeness Chart Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm lg:col-span-1 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Persentase Kelengkapan</h3>
                <p class="text-xs text-slate-500 mb-6">Kelengkapan kriteria akreditasi berdasarkan dokumen yang telah disetujui (diterima).</p>
            </div>
            
            <!-- Radial Progress Indicator -->
            <div class="flex flex-col items-center justify-center my-4">
                <div class="relative w-36 h-36 flex items-center justify-center">
                    <!-- Outer shadow circle -->
                    <div class="absolute inset-0 rounded-full border-8 border-slate-100"></div>
                    <!-- Status text -->
                    <div class="text-center z-10">
                        <span class="text-4xl font-extrabold text-slate-800">{{ $completenessPercent }}%</span>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1">{{ $completedCategories }} / {{ $totalCategories }} Kriteria</p>
                    </div>
                </div>
            </div>

            <!-- Horizontal explanation bar -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-blue-600 h-full rounded-full transition-all duration-500" style="width: {{ $completenessPercent }}%"></div>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-500 mt-2.5">
                    <span>Progres Akreditasi</span>
                    <a href="{{ route('monitoring') }}" class="text-blue-600 font-semibold hover:underline flex items-center">
                        Lihat Detail
                        <svg class="w-3.5 h-3.5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activities / Uploads -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm lg:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-slate-900">Dokumen Terbaru</h3>
                    @if(auth()->user()->role !== 'tim_akreditasi')
                        <a href="{{ route('documents.create') }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold hover:bg-blue-700 shadow shadow-blue-500/10 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Unggah Dokumen
                        </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    @if($recentDocuments->count() > 0)
                        <table class="min-w-full divide-y divide-slate-100 text-left">
                            <thead>
                                <tr>
                                    <th class="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Dokumen</th>
                                    <th class="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</th>
                                    <th class="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                                    <th class="pb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($recentDocuments as $doc)
                                    <tr class="hover:bg-slate-50 transition-colors group">
                                        <td class="py-3 pr-3 text-sm">
                                            <a href="{{ route('documents.show', $doc->id) }}" class="font-medium text-slate-700 group-hover:text-blue-600 block truncate max-w-[200px]">
                                                {{ $doc->title }}
                                            </a>
                                            <span class="text-[10px] text-slate-400 font-medium">{{ $doc->academic_year }} &bull; Oleh {{ $doc->uploader->name ?? 'Sistem' }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-xs text-slate-500 font-medium">
                                            {{ $doc->category->name }}
                                        </td>
                                        <td class="py-3 px-3 text-xs text-slate-500">
                                            {{ $doc->created_at->format('d/m/Y') }}
                                        </td>
                                        <td class="py-3 pl-3 text-xs">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full font-semibold text-[10px] border 
                                                @if($doc->status === 'diterima') bg-emerald-50 text-emerald-700 border-emerald-200
                                                @elseif($doc->status === 'menunggu') bg-amber-50 text-amber-700 border-amber-200
                                                @elseif($doc->status === 'perlu_revisi') bg-indigo-50 text-indigo-700 border-indigo-200
                                                @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $doc->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-8 text-slate-400 text-sm">
                            Belum ada dokumen yang diunggah.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-blue-600 hover:underline flex items-center">
                    Lihat Semua Dokumen
                    <svg class="w-3.5 h-3.5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

    </div>

    <!-- Detailed Checklist of Categories -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Status Dokumen per Kriteria</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($categories as $category)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-bold text-slate-800 text-sm truncate pr-2" title="{{ $category->name }}">{{ $category->name }}</h4>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold border uppercase tracking-wider
                                @if($category->approved_count > 0) bg-emerald-50 text-emerald-700 border-emerald-200
                                @else bg-slate-100 text-slate-500 border-slate-200 @endif">
                                {{ $category->approved_count > 0 ? 'Lengkap' : 'Belum Ada' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 line-clamp-2 mb-4" title="{{ $category->description }}">
                            {{ $category->description ?? 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                    
                    <div class="pt-3 border-t border-slate-200/60 flex items-center justify-between text-[11px] text-slate-600">
                        <div class="flex items-center space-x-2">
                            <span class="bg-slate-200 text-slate-700 px-1.5 py-0.5 rounded font-medium" title="Total Dokumen">{{ $category->documents_count }} total</span>
                            @if($category->pending_count > 0)
                                <span class="bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded font-semibold" title="Menunggu Validasi">{{ $category->pending_count }} waiting</span>
                            @endif
                        </div>
                        <a href="{{ route('documents.index', ['category_id' => $category->id]) }}" class="text-blue-600 font-semibold hover:underline">
                            Lihat berkas
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
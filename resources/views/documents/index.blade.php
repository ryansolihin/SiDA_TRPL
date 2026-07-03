@extends('layouts.app')

@section('title', 'Daftar Dokumen')
@section('page_title', 'Daftar Dokumen')
@section('page_subtitle', 'Cari, saring, dan kelola seluruh dokumen pendukung akreditasi.')

@section('content')
    <!-- Search & Filter Card -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm mb-8">
        <form action="{{ route('documents.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            
            <!-- Search Text Input -->
            <div class="md:col-span-1">
                <label for="search" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Cari Dokumen</label>
                <div class="relative">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Judul atau deskripsi..."
                        class="block w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg text-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Filter Category Selection -->
            <div>
                <label for="category_id" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Kategori Kriteria</label>
                <select id="category_id" name="category_id"
                    class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Academic Year Selection -->
            <div>
                <label for="academic_year" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Tahun Akademik</label>
                <select id="academic_year" name="academic_year"
                    class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Tahun</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Selection -->
            <div>
                <label for="status" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1.5">Status Validasi</label>
                <select id="status" name="status"
                    class="block w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Pemeriksaan</option>
                    <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="perlu_revisi" {{ request('status') === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Buttons Grid Column -->
            <div class="md:col-span-4 flex items-center justify-between pt-2 border-t border-slate-100 mt-2">
                <div class="inline-flex space-x-2">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-sm font-semibold transition-colors cursor-pointer">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('documents.index') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">
                        Reset
                    </a>
                </div>

                @if(auth()->user()->role !== 'tim_akreditasi')
                    <a href="{{ route('documents.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-md shadow-blue-500/10 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Unggah Dokumen
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Document Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        @if($documents->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama Dokumen & Tahun</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Kategori</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Pengunggah</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="py-4 px-6 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($documents as $doc)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="py-4 px-6 text-sm">
                                    <a href="{{ route('documents.show', $doc->id) }}" class="font-bold text-slate-800 hover:text-blue-600 block transition-colors">
                                        {{ $doc->title }}
                                    </a>
                                    @if($doc->description)
                                        <p class="text-xs text-slate-400 mt-0.5 line-clamp-1 max-w-sm">{{ $doc->description }}</p>
                                    @endif
                                </td>
                                <td class="py-4 px-6 text-xs font-semibold text-slate-600">
                                    {{ $doc->category->name }}
                                </td>
                                <td class="py-4 px-6 text-xs text-slate-500">
                                    <div class="font-medium text-slate-700">{{ $doc->uploader->name ?? 'Sistem' }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium">{{ $doc->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="py-4 px-6 text-xs">
                                    <div class="flex flex-col items-start">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase tracking-wider border 
                                            @if($doc->status === 'diterima') bg-emerald-50 text-emerald-700 border-emerald-200
                                            @elseif($doc->status === 'menunggu') bg-amber-50 text-amber-700 border-amber-200
                                            @elseif($doc->status === 'perlu_revisi') bg-indigo-50 text-indigo-700 border-indigo-200
                                            @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                            {{ ucfirst(str_replace('_', ' ', $doc->status)) }}
                                        </span>
                                        <span class="text-[10px] font-semibold text-slate-400 mt-1 bg-slate-100 px-1.5 py-0.5 rounded">
                                            TA {{ $doc->academic_year }}
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-right text-xs">
                                    <div class="inline-flex items-center space-x-1.5">
                                        <!-- Detail Button -->
                                        <a href="{{ route('documents.show', $doc->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg transition-colors" title="Lihat Detail & Log">
                                            Detail
                                        </a>

                                        <!-- Download Button -->
                                        <a href="{{ route('documents.download', $doc->id) }}" class="inline-flex items-center px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold rounded-lg transition-colors" title="Unduh File">
                                            <svg class="w-4 h-4 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            Unduh
                                        </a>

                                        <!-- Delete Button (Conditions applied in Controller: Admin can delete all, Dosen can only delete own pending/revision) -->
                                        @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'dosen' && $doc->uploaded_by === auth()->id() && $doc->status !== 'diterima'))
                                            <form action="{{ route('documents.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus berkas dokumen ini?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-semibold rounded-lg transition-colors cursor-pointer" title="Hapus Dokumen">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Wrapper -->
            @if($documents->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $documents->links() }}
                </div>
            @endif

        @else
            <div class="text-center py-16 text-slate-400">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-sm font-semibold">Tidak Ada Dokumen Ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau pengaturan saringan Anda.</p>
            </div>
        @endif
    </div>
@endsection

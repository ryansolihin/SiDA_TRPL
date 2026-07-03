@extends('layouts.app')

@section('title', $document->title)
@section('page_title', 'Detail Dokumen')
@section('page_subtitle', 'Tinjau detail informasi berkas, riwayat validasi, dan log revisi.')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Document Info & History (Left / 2 columns) -->
        <div class="lg:col-span-2 space-y-8">
            
            <!-- Metadata Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-start justify-between pb-4 border-b border-slate-100 mb-6">
                    <div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                            {{ $document->category->name }}
                        </span>
                        <h3 class="text-xl font-bold text-slate-900 mt-2">{{ $document->title }}</h3>
                        <p class="text-xs text-slate-400 font-medium mt-1">Tahun Akademik: {{ $document->academic_year }}</p>
                    </div>

                    <span class="inline-flex items-center px-3 py-1 rounded-full font-bold text-xs uppercase tracking-wider border 
                        @if($document->status === 'diterima') bg-emerald-50 text-emerald-700 border-emerald-200
                        @elseif($document->status === 'menunggu') bg-amber-50 text-amber-700 border-amber-200
                        @elseif($document->status === 'perlu_revisi') bg-indigo-50 text-indigo-700 border-indigo-200
                        @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                        {{ ucfirst(str_replace('_', ' ', $document->status)) }}
                    </span>
                </div>

                <div class="space-y-4">
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Deskripsi Dokumen</h4>
                        <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                            {{ $document->description ?? 'Tidak ada deskripsi berkas.' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Diunggah Oleh</h4>
                            <div class="flex items-center mt-2">
                                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 text-xs mr-2.5">
                                    {{ strtoupper(substr($document->uploader->name ?? 'S', 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $document->uploader->name ?? 'Sistem' }}</p>
                                    <p class="text-[10px] text-slate-400 font-medium capitalize">{{ $document->uploader->role ?? 'User' }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Unggah</h4>
                            <p class="text-sm font-medium text-slate-800 mt-2">
                                {{ $document->created_at->translatedFormat('d F Y, H:i') }}
                            </p>
                            <p class="text-[10px] text-slate-400 font-medium">Selisih: {{ $document->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Download Card Section -->
                <div class="mt-8 p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-center justify-between">
                    <div class="flex items-center space-x-3 mb-4 sm:mb-0">
                        <div class="bg-blue-100 text-blue-600 p-2.5 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">Nama File Lampiran</span>
                            <span class="text-sm font-bold text-slate-800 truncate max-w-xs block" title="{{ basename($document->file_path) }}">
                                {{ basename($document->file_path) }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('documents.download', $document->id) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold shadow-md shadow-blue-500/10 transition-colors">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Unduh Berkas
                    </a>
                </div>
            </div>

            <!-- Validation Log / Timeline -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Riwayat Validasi & Pemeriksaan
                </h3>

                @if($document->validations->count() > 0)
                    <div class="relative pl-6 border-l-2 border-slate-100 space-y-6">
                        @foreach($document->validations as $val)
                            <div class="relative">
                                <!-- Dot indicator on line -->
                                <span class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full border-2 bg-white
                                    @if($val->status === 'diterima') border-emerald-500 bg-emerald-100
                                    @elseif($val->status === 'perlu_revisi') border-indigo-500 bg-indigo-100
                                    @else border-rose-500 bg-rose-100 @endif">
                                </span>
                                
                                <div>
                                    <div class="flex items-start sm:items-center justify-between flex-col sm:flex-row">
                                        <div>
                                            <span class="text-xs font-bold text-slate-800">
                                                Status diubah menjadi 
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold border uppercase tracking-wider
                                                    @if($val->status === 'diterima') bg-emerald-50 text-emerald-700 border-emerald-100
                                                    @elseif($val->status === 'perlu_revisi') bg-indigo-50 text-indigo-700 border-indigo-100
                                                    @else bg-rose-50 text-rose-700 border-rose-100 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $val->status)) }}
                                                </span>
                                            </span>
                                            <p class="text-[10px] text-slate-400 font-semibold mt-0.5">
                                                Oleh: {{ $val->validator->name ?? 'Sistem' }} ({{ ucfirst(str_replace('_', ' ', $val->validator->role ?? 'Validator')) }})
                                            </p>
                                        </div>
                                        <span class="text-[10px] font-semibold text-slate-400 mt-1 sm:mt-0">
                                            {{ $val->validated_at->translatedFormat('d F Y, H:i') }}
                                        </span>
                                    </div>
                                    @if($val->notes)
                                        <div class="mt-2.5 p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 leading-relaxed">
                                            <span class="font-bold text-slate-700 block mb-0.5">Catatan Pemeriksa:</span>
                                            {{ $val->notes }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-6 text-slate-400 text-xs">
                        Belum ada riwayat pemeriksaan untuk dokumen ini.
                    </div>
                @endif
            </div>

        </div>

        <!-- Validation Action Panel (Right / 1 column) -->
        <div class="space-y-6">
            
            @if(auth()->user()->role !== 'dosen')
                <!-- Validation Panel Card -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pemeriksaan Dokumen</h3>
                    <p class="text-xs text-slate-500 mb-6">Ubah status verifikasi dokumen ini dan berikan catatan evaluasi jika diperlukan.</p>

                    <form action="{{ route('documents.validate', $document->id) }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <div>
                            <label for="status" class="block text-sm font-semibold text-slate-700">Keputusan Evaluasi</label>
                            <select id="status" name="status" required onchange="toggleNotesField()"
                                class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="">-- Pilih Keputusan --</option>
                                <option value="diterima" {{ old('status', $document->status) === 'diterima' ? 'selected' : '' }}>Diterima (Disetujui)</option>
                                <option value="perlu_revisi" {{ old('status', $document->status) === 'perlu_revisi' ? 'selected' : '' }}>Perlu Revisi (Butuh Perbaikan)</option>
                                <option value="ditolak" {{ old('status', $document->status) === 'ditolak' ? 'selected' : '' }}>Ditolak (Dibatalkan)</option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" id="notes-label" class="block text-sm font-semibold text-slate-700">Catatan Pemeriksaan</label>
                            <textarea id="notes" name="notes" rows="5" placeholder="Tuliskan catatan detail hasil pemeriksaan berkas..."
                                class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('notes') border-rose-500 @enderror">{{ old('notes') }}</textarea>
                            <p id="notes-hint" class="mt-1 text-[10px] text-slate-400">Catatan wajib diisi jika status Ditolak atau Perlu Revisi.</p>
                            @error('notes')
                                <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex justify-end">
                            <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors cursor-pointer">
                                Simpan Keputusan
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <!-- Dosen feedback card about status if rejected / revision -->
                @if($document->status === 'perlu_revisi' || $document->status === 'ditolak')
                    <div class="p-6 rounded-2xl bg-indigo-50 border border-indigo-200 shadow-sm">
                        <h4 class="text-sm font-bold text-indigo-900 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            Tindakan Perlu Dilakukan
                        </h4>
                        <p class="text-xs text-indigo-700 leading-relaxed mb-4">
                            Dokumen ini membutuhkan perbaikan atau penolakan. Silakan tinjau catatan validator terbaru pada bagian riwayat, lakukan perbaikan dokumen, lalu hapus dokumen lama ini dan unggah kembali berkas revisi yang baru.
                        </p>
                    </div>
                @endif
            @endif

        </div>

    </div>

    <!-- Script to toggle notes input label based on status -->
    <script>
        function toggleNotesField() {
            const statusSelect = document.getElementById('status');
            const notesLabel = document.getElementById('notes-label');
            const notesInput = document.getElementById('notes');
            
            if (statusSelect.value === 'perlu_revisi' || statusSelect.value === 'ditolak') {
                notesLabel.innerText = 'Catatan Pemeriksaan (Wajib)';
                notesInput.setAttribute('required', 'required');
            } else {
                notesLabel.innerText = 'Catatan Pemeriksaan (Opsional)';
                notesInput.removeAttribute('required');
            }
        }
        
        // Run once on load
        window.addEventListener('DOMContentLoaded', toggleNotesField);
    </script>
@endsection

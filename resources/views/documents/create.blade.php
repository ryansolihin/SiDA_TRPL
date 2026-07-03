@extends('layouts.app')

@section('title', 'Unggah Dokumen')
@section('page_title', 'Unggah Dokumen')
@section('page_subtitle', 'Tambahkan dokumen baru pendukung akreditasi LAM INFOKOM.')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl border border-slate-200 shadow-sm">
        
        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-slate-100">
            <div class="bg-blue-50 text-blue-600 p-2 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-900">Formulir Unggah Dokumen</h3>
                <p class="text-xs text-slate-500">Pastikan informasi metadata diisi dengan benar sebelum mengunggah file.</p>
            </div>
        </div>

        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Title Field -->
            <div>
                <label for="title" class="block text-sm font-semibold text-slate-700">Nama / Judul Dokumen</label>
                <input type="text" id="title" name="title" required value="{{ old('title') }}" placeholder="Contoh: RPS Pemrograman Web 2024"
                    class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('title') border-rose-500 @enderror">
                @error('title')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Category & Academic Year Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Category Select Field -->
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori Kriteria</label>
                    <select id="category_id" name="category_id" required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Academic Year Field -->
                <div>
                    <label for="academic_year" class="block text-sm font-semibold text-slate-700">Tahun Akademik</label>
                    <input type="text" id="academic_year" name="academic_year" required value="{{ old('academic_year', '2024/2025') }}" placeholder="Contoh: 2024/2025"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('academic_year') border-rose-500 @enderror">
                    @error('academic_year')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Description Field -->
            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700">Deskripsi Singkat (Opsional)</label>
                <textarea id="description" name="description" rows="3" placeholder="Tambahkan penjelasan singkat mengenai isi berkas dokumen..."
                    class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- File Upload Input Area -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Unggah Berkas File</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-xl hover:border-blue-500 transition-colors bg-slate-50">
                    <div class="space-y-1.5 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4-4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-slate-600 justify-center">
                            <label for="file" class="relative cursor-pointer bg-white rounded-md font-semibold text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                <span>Pilih file</span>
                                <input id="file" name="file" type="file" required class="sr-only">
                            </label>
                            <p class="pl-1">atau seret berkas ke sini</p>
                        </div>
                        <p class="text-xs text-slate-400">PDF, DOCX, XLSX, JPG, atau PNG hingga 10MB</p>
                    </div>
                </div>
                <!-- Dynamic feedback of selected file -->
                <div id="file-selected-name" class="mt-2 text-xs font-semibold text-emerald-600 hidden"></div>
                @error('file')
                    <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('documents.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">
                    Batal
                </a>
                
                <button type="submit" class="inline-flex justify-center py-2 px-6 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors cursor-pointer">
                    Unggah Dokumen
                </button>
            </div>

        </form>

    </div>

    <!-- JS to update selected filename visually -->
    <script>
        const fileInput = document.getElementById('file');
        const fileSelectedName = document.getElementById('file-selected-name');
        
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                fileSelectedName.innerText = 'Berkas terpilih: ' + fileInput.files[0].name;
                fileSelectedName.classList.remove('hidden');
            } else {
                fileSelectedName.classList.add('hidden');
            }
        });
    </script>
@endsection

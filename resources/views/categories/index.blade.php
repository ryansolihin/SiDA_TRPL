@extends('layouts.app')

@section('title', 'Kategori Dokumen')
@section('page_title', 'Kategori Dokumen')
@section('page_subtitle', 'Kelola kriteria akreditasi LAM INFOKOM sebagai pengelompokan dokumen.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- Category List Table (Left) -->
        <div class="xl:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900">Daftar Kategori</h3>
                    <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg text-xs font-semibold">
                        {{ $categories->count() }} Kategori Kriteria
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider rounded-l-lg">Nama Kriteria</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Deskripsi</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Jumlah Dokumen</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right rounded-r-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($categories as $cat)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 text-sm font-bold text-slate-800">
                                        {{ $cat->name }}
                                    </td>
                                    <td class="py-4 px-4 text-xs text-slate-500 max-w-[240px] truncate" title="{{ $cat->description }}">
                                        {{ $cat->description ?? 'Tidak ada deskripsi.' }}
                                    </td>
                                    <td class="py-4 px-4 text-xs">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-700">
                                            {{ $cat->documents_count }} dokumen
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-right text-sm">
                                        <div class="inline-flex items-center space-x-2">
                                            <button type="button" 
                                                onclick="setEditMode({ id: {{ $cat->id }}, name: '{{ addslashes($cat->name) }}', description: '{{ addslashes($cat->description ?? "") }}' })"
                                                class="inline-flex items-center px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition-colors cursor-pointer">
                                                Edit
                                            </button>
                                            
                                            <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Seluruh dokumen di bawah kategori ini juga akan terhapus.')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-lg transition-colors cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add/Edit Dynamic Form Card (Right) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm sticky top-24 h-fit">
            <h3 id="form-card-title" class="text-lg font-bold text-slate-900 mb-2">Tambah Kategori Baru</h3>
            <p id="form-card-subtitle" class="text-xs text-slate-500 mb-6">Tambahkan kriteria baru untuk klasifikasi dokumen akreditasi.</p>

            <form id="category-form" action="{{ route('categories.store') }}" method="POST" class="space-y-5">
                @csrf
                <div id="method-container"></div> <!-- PUT method goes here when editing -->

                <div>
                    <label for="form-name" class="block text-sm font-semibold text-slate-700">Nama Kategori</label>
                    <input type="text" id="form-name" name="name" required value="{{ old('name') }}"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="form-description" class="block text-sm font-semibold text-slate-700">Deskripsi Kategori</label>
                    <textarea id="form-description" name="description" rows="4"
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <button type="button" id="cancel-edit-btn" onclick="resetForm()"
                        class="hidden px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    
                    <button type="submit" id="submit-btn"
                        class="ml-auto inline-flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors cursor-pointer">
                        Tambah Kategori
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Edit Category Script -->
    <script>
        function setEditMode(cat) {
            // Edit Header
            document.getElementById('form-card-title').innerText = 'Edit Kategori';
            document.getElementById('form-card-subtitle').innerText = 'Ubah nama dan deskripsi kategori kriteria ' + cat.name + '.';
            
            // Populate Fields
            document.getElementById('form-name').value = cat.name;
            document.getElementById('form-description').value = cat.description;

            // Setup Form Route & Method
            const form = document.getElementById('category-form');
            form.action = '/categories/' + cat.id;
            
            const methodContainer = document.getElementById('method-container');
            methodContainer.innerHTML = '@method("PUT")';

            // Show Cancel button
            document.getElementById('cancel-edit-btn').classList.remove('hidden');
            document.getElementById('submit-btn').innerText = 'Perbarui Kategori';
            
            // Scroll right card to view on mobile
            document.getElementById('form-card-title').scrollIntoView({ behavior: 'smooth' });
        }

        function resetForm() {
            // Reset Header
            document.getElementById('form-card-title').innerText = 'Tambah Kategori Baru';
            document.getElementById('form-card-subtitle').innerText = 'Tambahkan kriteria baru untuk klasifikasi dokumen akreditasi.';
            
            // Clear Fields
            document.getElementById('category-form').reset();
            document.getElementById('form-name').value = '';
            document.getElementById('form-description').value = '';

            // Reset Form Action & Method
            const form = document.getElementById('category-form');
            form.action = '{{ route("categories.store") }}';
            
            const methodContainer = document.getElementById('method-container');
            methodContainer.innerHTML = '';

            // Hide Cancel button
            document.getElementById('cancel-edit-btn').classList.add('hidden');
            document.getElementById('submit-btn').innerText = 'Tambah Kategori';
        }
    </script>
@endsection

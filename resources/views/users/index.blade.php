@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola data akun pengguna prodi TRPL beserta penugasan peran.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        
        <!-- User List Table (Left) -->
        <div class="xl:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-slate-900">Daftar Pengguna</h3>
                    <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg text-xs font-semibold">
                        {{ $users->count() }} Pengguna Terdaftar
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left">
                        <thead>
                            <tr class="bg-slate-50">
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider rounded-l-lg">Nama & Email</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Peran (Role)</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right rounded-r-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($users as $u)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 text-sm">
                                        <div class="font-bold text-slate-800">{{ $u->name }}</div>
                                        <div class="text-xs text-slate-400 font-medium">{{ $u->email }}</div>
                                    </td>
                                    <td class="py-4 px-4 text-xs">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold text-[10px] uppercase tracking-wider border 
                                            @if($u->role === 'admin') bg-rose-50 text-rose-700 border-rose-200
                                            @elseif($u->role === 'tim_akreditasi') bg-amber-50 text-amber-700 border-amber-200
                                            @else bg-emerald-50 text-emerald-700 border-emerald-200 @endif">
                                            {{ str_replace('_', ' ', $u->role) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-right text-sm">
                                        <div class="inline-flex items-center space-x-2">
                                            <button type="button" 
                                                onclick="setEditMode({ id: {{ $u->id }}, name: '{{ addslashes($u->name) }}', email: '{{ addslashes($u->email) }}', role: '{{ $u->role }}' })"
                                                class="inline-flex items-center px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition-colors cursor-pointer">
                                                Edit
                                            </button>
                                            
                                            @if($u->id !== auth()->id())
                                                <form action="{{ route('users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Semua dokumen yang diunggah tetap dipertahankan.')" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-lg transition-colors cursor-pointer">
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
            </div>
        </div>

        <!-- Add/Edit Dynamic Form Card (Right) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm sticky top-24 h-fit">
            <h3 id="form-card-title" class="text-lg font-bold text-slate-900 mb-2">Tambah Pengguna Baru</h3>
            <p id="form-card-subtitle" class="text-xs text-slate-500 mb-6">Daftarkan akun baru ke dalam sistem beserta hak aksesnya.</p>

            <form id="user-form" action="{{ route('users.store') }}" method="POST" class="space-y-5">
                @csrf
                <div id="method-container"></div> <!-- PUT method goes here when editing -->

                <div>
                    <label for="form-name" class="block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input type="text" id="form-name" name="name" required value="{{ old('name') }}"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="form-email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                    <input type="email" id="form-email" name="email" required value="{{ old('email') }}"
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('email') border-rose-500 @enderror">
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="form-role" class="block text-sm font-semibold text-slate-700">Peran (Role)</label>
                    <select id="form-role" name="role" required
                        class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                        <option value="dosen" {{ old('role') === 'dosen' ? 'selected' : '' }}>Dosen / Pengguna Internal</option>
                        <option value="tim_akreditasi" {{ old('role') === 'tim_akreditasi' ? 'selected' : '' }}>Tim Akreditasi prodi</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator Sistem</option>
                    </select>
                    @error('role')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="form-password" id="password-label" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                    <input type="password" id="form-password" name="password" required
                        class="mt-1 appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('password') border-rose-500 @enderror">
                    <p id="password-hint" class="mt-1 text-[10px] text-slate-400">Minimal 8 karakter.</p>
                    @error('password')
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
                        Tambah Pengguna
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Edit User Script -->
    <script>
        function setEditMode(user) {
            // Edit Header
            document.getElementById('form-card-title').innerText = 'Edit Pengguna';
            document.getElementById('form-card-subtitle').innerText = 'Ubah detail data pengguna ' + user.name + '.';
            
            // Populate Fields
            document.getElementById('form-name').value = user.name;
            document.getElementById('form-email').value = user.email;
            document.getElementById('form-role').value = user.role;
            
            // Adjust password requirements for edit
            document.getElementById('form-password').removeAttribute('required');
            document.getElementById('password-label').innerText = 'Kata Sandi Baru (Opsional)';
            document.getElementById('password-hint').innerText = 'Biarkan kosong jika tidak ingin mengubah kata sandi.';

            // Setup Form Route & Method
            const form = document.getElementById('user-form');
            form.action = '/users/' + user.id;
            
            const methodContainer = document.getElementById('method-container');
            methodContainer.innerHTML = '@method("PUT")';

            // Show Cancel button
            document.getElementById('cancel-edit-btn').classList.remove('hidden');
            document.getElementById('submit-btn').innerText = 'Perbarui Data';
            
            // Scroll right card to view on mobile
            document.getElementById('form-card-title').scrollIntoView({ behavior: 'smooth' });
        }

        function resetForm() {
            // Reset Header
            document.getElementById('form-card-title').innerText = 'Tambah Pengguna Baru';
            document.getElementById('form-card-subtitle').innerText = 'Daftarkan akun baru ke dalam sistem beserta hak aksesnya.';
            
            // Clear Fields
            document.getElementById('user-form').reset();
            document.getElementById('form-name').value = '';
            document.getElementById('form-email').value = '';
            document.getElementById('form-role').value = 'dosen';
            
            // Reset Password requirements
            document.getElementById('form-password').setAttribute('required', 'required');
            document.getElementById('password-label').innerText = 'Kata Sandi';
            document.getElementById('password-hint').innerText = 'Minimal 8 karakter.';

            // Reset Form Action & Method
            const form = document.getElementById('user-form');
            form.action = '{{ route("users.store") }}';
            
            const methodContainer = document.getElementById('method-container');
            methodContainer.innerHTML = '';

            // Hide Cancel button
            document.getElementById('cancel-edit-btn').classList.add('hidden');
            document.getElementById('submit-btn').innerText = 'Tambah Pengguna';
        }
    </script>
@endsection

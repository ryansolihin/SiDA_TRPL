<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiDA TRPL</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased flex">

    <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-white shadow-2xl z-10">
        <div class="mx-auto w-full max-w-sm lg:w-96">
            <!-- Branding -->
            <div class="flex items-center space-x-3 mb-8">
                <div class="bg-blue-600 p-2.5 rounded-xl text-white shadow-lg shadow-blue-500/20">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">SiDA TRPL</h2>
                    <p class="text-xs text-slate-500">Sistem Dokumen Akreditasi D4 TRPL</p>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-slate-900">Masuk ke Akun Anda</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola dokumen akreditasi LAM INFOKOM secara administratif.
                </p>
            </div>

            <!-- Session Status Alert -->
            @if(session('success'))
                <div class="mt-4 p-3 rounded-lg bg-emerald-50 text-emerald-800 text-xs font-medium border border-emerald-100 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="mt-8">
                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Alamat Email</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                                class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('email') border-rose-500 ring-rose-500 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-2 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Kata Sandi</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="appearance-none block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('password') border-rose-500 ring-rose-500 @enderror">
                        </div>
                        @error('password')
                            <p class="mt-2 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                            <label for="remember" class="ml-2 block text-xs text-slate-500">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors cursor-pointer">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>

            <!-- Testing Credentials Helper Card -->
            <div class="mt-10 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <h4 class="text-xs font-semibold text-slate-700 mb-2 flex items-center">
                    <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Data Akun Demo Uji Coba:
                </h4>
                <div class="space-y-1.5 text-[11px] text-slate-600">
                    <div><span class="font-medium text-slate-800">Admin:</span> admin@sida.test / password</div>
                    <div><span class="font-medium text-slate-800">Tim Akreditasi:</span> tim@sida.test / password</div>
                    <div><span class="font-medium text-slate-800">Dosen:</span> dosen@sida.test / password</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side Cover (Desktop Only) -->
    <div class="hidden lg:block relative w-0 flex-1 bg-slate-900">
        <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900 to-blue-900/40 opacity-90 z-0"></div>
        <div class="absolute inset-0 flex flex-col justify-between p-16 text-white z-10">
            <div class="flex items-center space-x-2">
                <span class="font-bold tracking-wider text-xl">SiDA TRPL</span>
            </div>
            <div>
                <blockquote class="space-y-4">
                    <p class="text-3xl font-semibold leading-relaxed tracking-tight">
                        "Kelola dokumen akreditasi secara terstruktur, kolaboratif, dan terpusat dalam satu platform terintegrasi."
                    </p>
                    <footer class="text-sm text-slate-400 font-medium">
                        Program Studi D4 Teknologi Rekayasa Perangkat Lunak
                    </footer>
                </blockquote>
            </div>
            <div class="text-xs text-slate-500">
                &copy; {{ date('Y') }} SiDA TRPL. All Rights Reserved.
            </div>
        </div>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun - University Talent Hub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white text-gray-900">

    <div class="flex min-h-screen">

        {{-- Bagian Kiri (Branding) --}}
        <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-[#7c3aed] via-[#ec4899] to-[#f97316] flex-col justify-between p-12 text-white relative overflow-hidden">
            
            <div class="flex items-center gap-3 z-10">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center border border-white/30">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5"/>
                    </svg>
                </div>
                <span class="font-bold text-xl">University Talent Hub</span>
            </div>

            <div class="relative z-10 max-w-md">
                <h1 class="text-5xl font-extrabold leading-tight mb-6">
                    Setiap superpower mahasiswa berhak ditemukan kampus.
                </h1>
            </div>

            <div class="text-xs text-white/70">
                © 2026 University Talent Hub
            </div>

            <div class="absolute right-0 bottom-0 opacity-10 text-white select-none pointer-events-none transform translate-x-1/4 translate-y-1/4 scale-150">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-96 h-96">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
            </div>
            <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>

        </div>

        {{-- Bagian Kanan (Form) --}}
        <div class="w-full lg:w-1/2 flex justify-center items-center px-6 py-12 bg-white">
            
            <div class="w-full max-w-md">

                <a href="/" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#7c3aed] transition mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                    </svg>
                    Kembali ke Beranda
                </a>

                <h2 class="text-3xl font-extrabold mb-1 tracking-tight">
                    Daftar Akun Mahasiswa Baru
                </h2>

                <p class="text-gray-500 text-sm mb-6 font-medium">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-[#7c3aed] font-bold hover:underline">
                        Masuk
                    </a>
                </p>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama Anda"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nim" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            NIM / Nomor Induk Mahasiswa
                        </label>
                        <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required placeholder="Contoh: 2101234"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('nim')
                            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="faculty" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Fakultas
                        </label>
                        <input type="text" id="faculty" name="faculty" value="{{ old('faculty') }}" required placeholder="Contoh: Fakultas Teknik"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('faculty')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="study_program" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Program Studi
                        </label>
                        <input type="text" id="study_program" name="study_program" value="{{ old('study_program') }}" required placeholder="Contoh: Informatika"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('study_program')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="entry_year" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Tahun Masuk
                        </label>
                        <input type="number" id="entry_year" name="entry_year" value="{{ old('entry_year') }}" required min="2020" max="2100" placeholder="2026"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('entry_year')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Email Kampus
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@kampus.ac.id"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Password
                        </label>
                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                        <span class="text-[11px] text-gray-400 font-medium block mt-1">Syarat: 8+ karakter, 1 Angka</span>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold mb-1.5 text-gray-700">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password"
                            class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none text-sm font-medium transition">
                    </div>

                    <div class="flex items-start pt-1">
                        <input id="terms" type="checkbox" name="terms" required class="rounded border-gray-300 text-[#7c3aed] focus:ring-[#7c3aed]/20 mt-0.5 w-4 h-4 cursor-pointer">
                        <label for="terms" class="ml-2 text-xs font-bold text-gray-600 select-none cursor-pointer leading-tight">
                            Saya setuju dengan <a href="#" class="text-[#7c3aed] hover:underline">Ketentuan Layanan</a>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold py-3.5 rounded-xl transition shadow-md shadow-purple-100 mt-2">
                        Daftar Sekarang
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - University Talent Hub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white text-gray-900">

<div class="flex min-h-screen">

    <div class="hidden lg:flex w-1/2 bg-gradient-to-br from-[#7c3aed] via-[#ec4899] to-[#f97316] flex-col justify-between p-12 text-white relative overflow-hidden">

        <div class="flex items-center gap-3 z-10">
            <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center border border-white/30">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5"/>
                </svg>
            </div>

            <span class="font-bold text-xl">
                University Talent Hub
            </span>
        </div>

        <div class="relative z-10 max-w-md">

            <div class="bg-white/10 backdrop-blur-md border border-white/20 px-4 py-2 rounded-full text-xs inline-flex items-center gap-2 mb-6">
                ✨ Gamifikasi Talenta Mahasiswa
            </div>

            <h1 class="text-5xl font-extrabold leading-tight mb-6">
                Bangun profil talenta yang dilihat kampus & industri.
            </h1>

            <p class="text-white/80 leading-relaxed">
                Setiap skill, sertifikat, dan portofolio yang terverifikasi akan menghasilkan poin yang bisa ditukar menjadi reward.
            </p>

        </div>

        <div class="text-xs text-white/70">
            © 2026 University Talent Hub
        </div>

        <div class="absolute -left-20 -bottom-20 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>

    </div>

    <div class="w-full lg:w-1/2 flex justify-center items-center px-6 py-12">

        <div class="w-full max-w-md">

            <a href="/"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#7c3aed] transition mb-8">
                <svg xmlns="http://www.w3.org/2000/xl"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15.75 19.5L8.25 12l7.5-7.5"/>
                </svg>
                Kembali ke Beranda
            </a>

            <h2 class="text-3xl font-extrabold mb-2">
                Selamat Datang Kembali
            </h2>

            <p class="text-gray-500 text-sm mb-6">
                Masuk untuk mengelola profil talenta, poin, dan reward.
            </p>

            <p class="text-sm text-gray-500 mb-8">
                Belum punya akun?
                <a href="{{ route('register') }}"
                   class="text-[#7c3aed] font-semibold hover:underline">
                    Daftar sekarang
                </a>
            </p>

            @if(session('status'))
                <div class="mb-5 rounded-xl bg-green-50 border border-green-200 p-4 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-5">

                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@kampus.ac.id"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none">

                    @error('email')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="text-sm font-semibold">
                            Password
                        </label>

                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm text-[#7c3aed] hover:underline">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 focus:border-[#7c3aed] focus:ring-2 focus:ring-[#7c3aed]/20 outline-none">

                    @error('password')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-gray-300 text-[#7c3aed] focus:ring-[#7c3aed]/20 w-4 h-4">

                    <label for="remember_me"
                           class="ml-2 text-sm text-gray-500 select-none cursor-pointer">
                        Ingat akun saya
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold py-3.5 rounded-xl transition shadow-md shadow-purple-100">
                    Masuk
                </button>

            </form>

            <p class="text-center text-xs text-gray-400 mt-8">
                Dengan masuk, Anda menyetujui syarat dan ketentuan platform.
            </p>

        </div>

    </div>

</div>

</body>
</html>
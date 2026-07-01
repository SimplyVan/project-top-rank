<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dashboard - University Talent Hub</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#f8fafc] text-gray-900">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="hidden lg:flex w-64 bg-white border-r border-gray-100 flex-col justify-between fixed inset-y-0 left-0 z-20">
        <div>
            <div class="p-6 flex items-center gap-3">
                <div class="w-9 h-9 bg-gradient-to-br from-[#7c3aed] to-[#ec4899] rounded-xl flex items-center justify-center text-white shadow-md shadow-purple-100">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5"/>
                    </svg>
                </div>
                <div>
                    <span class="font-bold text-base block text-gray-800 leading-none">Talent Hub</span>
                    <span class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase">University</span>
                </div>
            </div>

            <nav class="px-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold bg-gradient-to-r from-[#7c3aed] via-[#ec4899] to-[#f97316] text-white shadow-md shadow-purple-100 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    Dashboard
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    Profil
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                    </svg>
                    Skill & Karya
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-2.25a1.125 1.125 0 00-1.125 1.125v3.375m9 0M9 15.375V11.25M15 11.25v4.125M12 3v12.375" />
                    </svg>
                    Leaderboard
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Reward
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 .414-.336.75-.75.75H4.5a.75.75 0 01-.75-.75v-4.25m16.5 0a3 3 0 00-3-3H6.75a3 3 0 00-3 3m16.5 0M3.75 14.15A3 3 0 016.75 11.15h10.5a3 3 0 013 3M12 3v8.25" />
                    </svg>
                    Opportunity
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.904-4.43a9.002 9.002 0 001.218-14.808 9.003 9.003 0 00-11.264 1.25A9.002 9.002 0 009.813 15.904z" />
                    </svg>
                    AI Coach
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50 m-4 rounded-xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                    EC
                </div>
                <div>
                    <span class="font-bold text-sm block text-gray-800 leading-tight">{{ Auth::user()->name ?? 'Evan Ck' }}</span>
                    <span class="text-xs text-gray-400 font-semibold">{{ $profile->xp ?? 0 }} XP</span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition rounded-lg hover:bg-white" title="Keluar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M19.5 12l-3-3m3 3l-3 3m3-3H9" />
                    </svg>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="w-full lg:pl-64 min-h-screen flex flex-col">
        
        <header class="p-6 lg:px-10 flex flex-col space-y-1">
            <span class="text-xs font-bold text-[#7c3aed] uppercase tracking-wider">Dashboard</span>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-2">
                Halo, {{ explode(' ', Auth::user()->name ?? 'Evan')[0] }} <span class="animate-bounce">👋</span>
            </h1>
            <p class="text-gray-500 text-sm">Selamat datang kembali di Talent Hub.</p>
        </header>

        <div class="px-6 lg:px-10 pb-10 space-y-8 flex-grow">
            
            {{-- STATS GRID --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Total XP --}}
                <div class="bg-gradient-to-br from-[#7c3aed] via-[#ec4899] to-[#f97316] rounded-3xl p-6 text-white shadow-xl shadow-purple-100 relative overflow-hidden flex flex-col justify-between min-h-[160px]">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest opacity-80">Total XP</span>
                        <div class="text-5xl font-extrabold mt-1">{{ $profile->xp ?? 0 }}</div>
                    </div>
                    <span class="text-xs font-medium opacity-90">poin terkumpul</span>
                    <div class="absolute right-4 bottom-4 opacity-10 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-24 h-24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 01Dec 5.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                </div>

                {{-- Leaderboard Rank --}}
                <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm flex flex-col justify-between min-h-[160px]">
                    <div>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Peringkat</span>
                        <div class="text-4xl font-black text-indigo-900 mt-2 flex items-baseline gap-1">
                            #1 <span class="text-xs font-semibold text-gray-400">dari 1</span>
                        </div>
                    </div>
                    <a href="#" class="text-xs font-bold text-[#7c3aed] hover:underline inline-flex items-center gap-1">
                        Lihat leaderboard <span class="text-sm">→</span>
                    </a>
                </div>

                {{-- Submission Status --}}
                <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm min-h-[160px] flex flex-col justify-between">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-2">Status Pengajuan</span>
                    <div class="space-y-2 flex-grow flex flex-col justify-center">
                        <div class="flex justify-between items-center text-sm">
                            <span class="flex items-center gap-2 text-gray-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Disetujui
                            </span>
                            <span class="font-bold text-gray-800">0</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="flex items-center gap-2 text-gray-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Menunggu
                            </span>
                            <span class="font-bold text-gray-800">0</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="flex items-center gap-2 text-gray-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-red-500"></span> Ditolak
                            </span>
                            <span class="font-bold text-gray-800">0</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- LEVEL MAHASISWA --}}
            <div class="bg-white rounded-3xl shadow-sm p-6">
                <div class="flex items-center gap-4">
                    <div class="text-5xl">
                        {{ $profile->level_icon ?? '🎓' }}
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">
                            {{ $profile->level_name ?? 'Beginner' }}
                        </h2>
                        <p class="text-gray-500">
                            Level Mahasiswa
                        </p>
                    </div>
                </div>

                <div class="mt-6">
                    <div class="flex justify-between text-sm mb-2">
                        <span>Progress Level</span>
                        <span>
                            {{ $profile->xp ?? 0 }} / {{ $profile->next_level_xp ?? 100 }} XP
                        </span>
                    </div>
                    <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                        <div class="bg-[#7c3aed] h-full transition-all duration-500"
                             style="width: {{ $profile->level_progress ?? 0 }}%">
                        </div>
                    </div>
                </div>
            </div>

            {{-- QUICK ACTIONS GRID --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                {{-- Ajukan Skill --}}
                <a href="#" class="bg-white border border-gray-50 hover:border-purple-100 p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 group">
                    <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center text-[#7c3aed] mb-4 group-hover:bg-[#7c3aed] group-hover:text-white transition">
                        <i class="fa-solid fa-award text-sm"></i>
                    </div>
                    <h3 class="font-bold text-sm text-gray-800 block">Ajukan Skill</h3>
                    <span class="text-[11px] text-gray-400 mt-0.5 block">Tambah kompetensi baru</span>
                </a>

                {{-- Tukar Reward --}}
                <a href="#" class="bg-white border border-gray-50 hover:border-purple-100 p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 group">
                    <div class="w-10 h-10 bg-pink-50 rounded-xl flex items-center justify-center text-[#ec4899] mb-4 group-hover:bg-[#ec4899] group-hover:text-white transition">
                        <i class="fa-solid fa-gift text-sm"></i>
                    </div>
                    <h3 class="font-bold text-sm text-gray-800 block">Tukar Reward</h3>
                    <span class="text-[11px] text-gray-400 mt-0.5 block">Gunakan poinmu</span>
                </a>

                {{-- Opportunity --}}
                <a href="#" class="bg-white border border-gray-50 hover:border-purple-100 p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 group">
                    <div class="w-10 h-10 bg-orange-50 rounded-xl flex items-center justify-center text-[#f97316] mb-4 group-hover:bg-[#f97316] group-hover:text-white transition">
                        <i class="fa-solid fa-briefcase text-sm"></i>
                    </div>
                    <h3 class="font-bold text-sm text-gray-800 block">Opportunity</h3>
                    <span class="text-[11px] text-gray-400 mt-0.5 block">Lihat peluang karir</span>
                </a>

                {{-- AI Coach --}}
                <a href="#" class="bg-white border border-gray-50 hover:border-purple-100 p-5 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition duration-200 group">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition">
                        <i class="fa-solid fa-robot text-sm"></i>
                    </div>
                    <h3 class="font-bold text-sm text-gray-800 block">AI Coach</h3>
                    <span class="text-[11px] text-gray-400 mt-0.5 block">Saran karir personal</span>
                </a>
            </div>

            {{-- LATEST SUBMISSIONS --}}
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Pengajuan Terbaru</h2>
                <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm">
                    <p class="text-sm text-gray-500 mb-0">
                        Belum ada pengajuan. 
                        <a href="#" class="text-[#7c3aed] font-bold hover:underline ml-1">Ajukan sekarang →</a>
                    </p>
                </div>
            </div>

        </div>
    </main>

</div>!

</body>
</html>
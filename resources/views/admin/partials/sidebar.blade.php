<aside class="hidden lg:flex w-64 bg-[#1e1e1e] flex-col justify-between fixed inset-y-0 left-0 z-20 text-gray-400">

    <div>
        {{-- Logo --}}
        <div class="p-6 flex items-center gap-3 border-b border-gray-800/50">
            <div class="w-9 h-9 bg-white rounded-xl flex items-center justify-center text-gray-900 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2.5"
                    stroke="currentColor"
                    class="w-5 h-5">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5" />
                </svg>
            </div>
            <div>
                <span class="font-bold text-base block text-white leading-none">
                    Talent Hub
                </span>
                <span class="text-[10px] text-gray-500 font-bold tracking-wider uppercase">
                    Admin Panel
                </span>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="p-4 space-y-1">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white font-semibold' }}">
                <i class="fa-solid fa-grid-2 w-5 text-center text-xs"></i>
                Dashboard
            </a>

            {{-- Mahasiswa --}}
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition hover:bg-white/5 hover:text-white font-semibold">
                <i class="fa-solid fa-users w-5 text-center text-xs"></i>
                Data Mahasiswa
            </a>

            {{-- Verifikasi --}}
            <a href="{{ route('admin.skills') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition {{ request()->routeIs('admin.skills*') ? 'bg-white/10 text-white font-bold' : 'hover:bg-white/5 hover:text-white font-semibold' }}">
                <i class="fa-solid fa-circle-check w-5 text-center text-xs"></i>
                Verifikasi
            </a>

            {{-- Reward --}}
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition hover:bg-white/5 hover:text-white font-semibold">
                <i class="fa-solid fa-gift w-5 text-center text-xs"></i>
                Reward
            </a>

            {{-- Leaderboard --}}
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition hover:bg-white/5 hover:text-white font-semibold">
                <i class="fa-solid fa-ranking-star w-5 text-center text-xs"></i>
                Leaderboard
            </a>

            {{-- Opportunity --}}
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition hover:bg-white/5 hover:text-white font-semibold">
                <i class="fa-solid fa-briefcase w-5 text-center text-xs"></i>
                Opportunity
            </a>
        </nav>
    </div>

    {{-- Footer --}}
    <div class="p-4 border-t border-gray-800/50">
        <div class="flex items-center gap-3 px-2 py-2">
            <div class="w-10 h-10 rounded-xl bg-gray-700 text-white font-bold flex items-center justify-center">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="overflow-hidden">
                <span class="block font-bold text-sm text-white truncate">
                    {{ Auth::user()->name }}
                </span>
                <span class="text-[11px] text-gray-500">
                    Administrator
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-400 hover:bg-red-500/10 hover:text-red-400 transition">
                <i class="fa-solid fa-right-from-bracket"></i>
                Keluar
            </button>
        </form>
    </div>

</aside>
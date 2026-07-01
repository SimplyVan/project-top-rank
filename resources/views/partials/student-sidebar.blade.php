<aside class="hidden lg:flex w-64 bg-white border-r border-gray-100 flex-col justify-between fixed inset-y-0 left-0 z-20">

    <div>
        <div class="p-6 flex items-center gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-[#7c3aed] to-[#ec4899] rounded-xl flex items-center justify-center text-white shadow-md shadow-purple-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5"/>
                </svg>
            </div>

            <div>
                <span class="font-bold text-base block text-gray-800 leading-none">
                    Talent Hub
                </span>
                <span class="text-[10px] text-gray-400 font-semibold tracking-wider uppercase">
                    University
                </span>
            </div>
        </div>

        <nav class="px-4 space-y-1">
            <a href="{{ route('student.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition {{ request()->routeIs('student.dashboard') ? 'bg-gradient-to-r from-[#7c3aed] via-[#ec4899] to-[#f97316] text-white shadow-md shadow-purple-100 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                <i class="fa-solid fa-gauge w-5 text-center"></i>
                Dashboard
            </a>

            <a href="{{ route('student.profile') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition {{ request()->routeIs('student.profile*') ? 'bg-gradient-to-r from-[#7c3aed] via-[#ec4899] to-[#f97316] text-white shadow-md shadow-purple-100 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                <i class="fa-solid fa-user w-5 text-center"></i>
                Profil
            </a>

            <a href="{{ route('student.skills') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition {{ request()->routeIs('student.skills*') ? 'bg-gradient-to-r from-[#7c3aed] via-[#ec4899] to-[#f97316] text-white shadow-md shadow-purple-100 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                <i class="fa-solid fa-award w-5 text-center"></i>
                Skill & Karya
            </a>

            <a href="{{ route('student.leaderboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-[#7c3aed]/10">
                🏆
                <span>
                    Leaderboard
                </span>
            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                <i class="fa-solid fa-gift w-5 text-center"></i>
                Reward
            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                <i class="fa-solid fa-briefcase w-5 text-center"></i>
                Opportunity
            </a>

            <a href="#"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-50 transition">
                <i class="fa-solid fa-robot w-5 text-center"></i>
                AI Coach
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-100 flex items-center justify-between bg-gray-50/50 m-4 rounded-xl">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-purple-600 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">
                <span class="font-bold text-sm block text-gray-800 leading-tight truncate">
                    {{ Auth::user()->name }}
                </span>
                <span class="text-xs text-gray-400 font-semibold">
                    {{ Auth::user()->profile->xp ?? 0 }} XP
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="p-2 text-gray-400 hover:text-red-500 transition">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
    </div>

</aside>
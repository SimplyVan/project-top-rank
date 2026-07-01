<header class="w-full border-b border-gray-100 bg-white sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#7c3aed] text-white rounded-full flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.263 15.518a2.225 2.225 0 002.046 1.41h11.382a2.225 2.225 0 002.046-1.41M12 4.25L3.75 8.25L12 12.25l8.25-4M12 12.25v6.5" />
                </svg>
            </div>
            <div>
                <span class="font-bold text-lg block leading-none text-[#1e293b]">Talent Hub</span>
                <span class="text-[10px] uppercase tracking-widest text-gray-400 font-semibold">University</span>
            </div>
        </div>

        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
            <a href="#fitur" class="hover:text-[#7c3aed] transition">Fitur</a>
            <a href="#alur" class="hover:text-[#7c3aed] transition">Alur</a>
            <a href="#poin" class="hover:text-[#7c3aed] transition">Poin</a>
        </nav>

        <div class="flex items-center gap-5">
            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-[#7c3aed] transition">Masuk</a>
            <a href="{{ route('login') }}" class="bg-[#7c3aed] text-white px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-[#6d28d9] transition shadow-sm">
                Mulai gratis
            </a>
        </div>
    </div>
</header>
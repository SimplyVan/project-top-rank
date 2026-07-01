<section class="relative flex flex-col items-center justify-center text-center px-6 pt-20 pb-16 max-w-5xl mx-auto">
    <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-100 px-4 py-1.5 rounded-full text-xs font-semibold text-amber-800 mb-6 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-amber-600">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21l8.904-4.452L21 21l-.813-5.096a11.956 11.956 0 01-2.013-4.706 11.957 11.957 0 01-2.012 4.706H9.813zM12 3v3.75m0-3.75a4.5 4.5 0 110 9 4.5 4.5 0 010-9z" />
        </svg>
        Gamifikasi + AI untuk talenta mahasiswa
    </div>

    <h1 class="text-[40px] md:text-[64px] font-extrabold tracking-tight text-[#1e293b] leading-[1.15] max-w-4xl mb-6">
        Setiap mahasiswa punya 
        <span class="bg-gradient-to-r from-[#a855f7] via-[#ec4899] to-[#f97316] bg-clip-text text-transparent">superpower</span>. 
        Buat kampus melihatnya.
    </h1>

    <p class="text-gray-500 text-base md:text-lg max-w-3xl leading-relaxed mb-10">
        University Talent Hub memetakan skill, sertifikat, dan portofolio mahasiswa 
        lewat sistem verifikasi admin, leaderboard poin, dan reward &mdash; semua di satu tempat.
    </p>

    <div class="flex flex-col sm:flex-row items-center gap-4 w-full sm:w-auto mb-20">
        <a href="{{ route('login') }}" class="w-full sm:w-auto bg-[#7c3aed] text-white px-6 py-3.5 rounded-xl font-medium text-sm hover:bg-[#6d28d9] transition shadow-md shadow-purple-200 flex items-center justify-center gap-2 group">
            Daftar sebagai mahasiswa
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 transform group-hover:translate-x-1 transition-transform">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
        <a href="#alur" class="w-full sm:w-auto bg-white border border-gray-200 text-gray-700 px-6 py-3.5 rounded-xl font-medium text-sm hover:bg-gray-50 transition shadow-sm flex items-center justify-center">
            Lihat cara kerjanya
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-4xl">
        <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm">
            <div class="text-[#7c3aed] text-4xl font-extrabold mb-1">10+</div>
            <div class="text-[11px] font-bold text-gray-400 tracking-wider uppercase">Level Poin</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm">
            <div class="text-[#7c3aed] text-4xl font-extrabold mb-1">8</div>
            <div class="text-[11px] font-bold text-gray-400 tracking-wider uppercase">Kategori Aktivitas</div>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-8 text-center shadow-sm">
            <div class="text-[#7c3aed] text-4xl font-extrabold mb-1">AI</div>
            <div class="text-[11px] font-bold text-gray-400 tracking-wider uppercase">Rekomendasi Karir</div>
        </div>
    </div>
</section>
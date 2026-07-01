<div>

    <h2 class="text-2xl font-bold mb-5">
        Quick Action
    </h2>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">

        {{-- Skill --}}
        <a href="{{ route('student.skills') }}"
           class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-lg transition group">
            <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center text-2xl">
                💡
            </div>
            <h3 class="font-bold text-lg mt-5 group-hover:text-[#7c3aed]">
                Ajukan Skill
            </h3>
            <p class="text-gray-500 text-sm mt-2">
                Tambahkan skill baru untuk diverifikasi admin.
            </p>
        </a>

        {{-- Sertifikat --}}
        <a href="#"
           class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-lg transition group">
            <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">
                📜
            </div>
            <h3 class="font-bold text-lg mt-5 group-hover:text-blue-600">
                Sertifikat
            </h3>
            <p class="text-gray-500 text-sm mt-2">
                Upload sertifikat kompetensi.
            </p>
        </a>

        {{-- Portfolio --}}
        <a href="#"
           class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-lg transition group">
            <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl">
                💼
            </div>
            <h3 class="font-bold text-lg mt-5 group-hover:text-green-600">
                Portfolio
            </h3>
            <p class="text-gray-500 text-sm mt-2">
                Kelola project dan pengalaman.
            </p>
        </a>

        {{-- Leaderboard --}}
        <a href="{{ route('student.leaderboard') }}"
           class="bg-white rounded-3xl p-6 shadow-sm hover:shadow-lg transition group">
            <div class="w-14 h-14 rounded-2xl bg-yellow-100 flex items-center justify-center text-2xl">
                🏆
            </div>
            <h3 class="font-bold text-lg mt-5 group-hover:text-yellow-600">
                Leaderboard
            </h3>
            <p class="text-gray-500 text-sm mt-2">
                Lihat peringkat seluruh mahasiswa.
            </p>
        </a>

    </div>

</div>
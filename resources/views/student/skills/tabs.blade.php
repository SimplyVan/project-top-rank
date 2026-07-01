<div class="flex gap-3">

    <a href="{{ route('student.skills', ['tab' => 'skill']) }}"
        class="px-5 py-3 rounded-2xl border
        {{ request('tab','skill')=='skill'
            ? 'bg-white shadow font-bold'
            : 'text-gray-500' }}">

        🏅 Skill

    </a>

    <a href="{{ route('student.skills', ['tab' => 'certificate']) }}"
        class="px-5 py-3 rounded-2xl border
        {{ request('tab')=='certificate'
            ? 'bg-white shadow font-bold'
            : 'text-gray-500' }}">

        📜 Sertifikat

    </a>

    <a href="{{ route('student.skills', ['tab' => 'portfolio']) }}"
        class="px-5 py-3 rounded-2xl border
        {{ request('tab')=='portfolio'
            ? 'bg-white shadow font-bold'
            : 'text-gray-500' }}">

        💼 Portofolio

    </a>

</div>
<div class="bg-white rounded-3xl shadow-sm p-8">

    <div class="flex items-center gap-5">
        <div class="text-6xl">
            {{ $profile->level_icon }}
        </div>

        <div>
            <h2 class="text-2xl font-bold">
                {{ $profile->level_name }}
            </h2>
            <p class="text-gray-500">
                Level Mahasiswa
            </p>
        </div>
    </div>

    <div class="mt-8">
        <div class="flex justify-between text-sm mb-2">
            <span>Progress</span>
            <span>
                {{ $profile->xp }} / {{ $profile->next_level_xp }} XP
            </span>
        </div>

        <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
            <div class="bg-[#7c3aed] h-full transition-all duration-500"
                 style="width: {{ $profile->level_progress }}%">
            </div>
        </div>
    </div>

</div>
<div class="bg-white rounded-3xl shadow-sm p-8">

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">
            Aktivitas Terbaru
        </h2>
    </div>

    @forelse($recentSkills as $skill)
        <div class="flex items-center justify-between border-b py-4">
            <div>
                <h3 class="font-semibold">
                    {{ $skill->name }}
                </h3>
                <p class="text-gray-500 text-sm">
                    {{ ucfirst($skill->status) }}
                </p>
            </div>

            <div>
                @if($skill->status == 'approved')
                    <span class="text-green-600 font-bold">
                        +{{ $skill->xp }} XP
                    </span>
                @elseif($skill->status == 'pending')
                    <span class="text-yellow-600 font-semibold">
                        Menunggu
                    </span>
                @else
                    <span class="text-red-600 font-semibold">
                        Ditolak
                    </span>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center py-10">
            <div class="text-5xl mb-4">
                📂
            </div>
            <p class="text-gray-500">
                Belum ada aktivitas.
            </p>
        </div>
    @endforelse

</div>
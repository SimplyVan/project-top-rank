<div class="bg-white rounded-3xl shadow-sm p-8">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">
            🏆 Top 5 Leaderboard
        </h2>
        <a href="{{ route('student.leaderboard') }}" class="text-[#7c3aed] font-semibold hover:underline">
            Lihat Semua
        </a>
    </div>

    @foreach($leaderboards as $index => $student)
        <div class="flex justify-between items-center py-4 border-b last:border-0">
            <div class="flex items-center gap-4">
                <div class="text-2xl">
                    @if($index == 0)
                        🥇
                    @elseif($index == 1)
                        🥈
                    @elseif($index == 2)
                        🥉
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>

                <div>
                    <h3 class="font-semibold">
                        {{ $student->user->name }}
                    </h3>
                    <p class="text-sm text-gray-500">
                        {{ $student->study_program }}
                    </p>
                </div>
            </div>

            <div class="font-bold text-[#7c3aed]">
                {{ number_format($student->xp) }} XP
            </div>
        </div>
    @endforeach

</div>
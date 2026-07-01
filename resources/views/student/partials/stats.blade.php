<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    {{-- Total XP --}}
    <div class="bg-white rounded-3xl shadow-sm p-6">
        <p class="text-sm text-gray-500">
            Total XP
        </p>
        <h2 class="text-4xl font-bold text-[#7c3aed] mt-3">
            {{ number_format($totalXp) }}
        </h2>
    </div>

    {{-- Ranking --}}
    <div class="bg-white rounded-3xl shadow-sm p-6">
        <p class="text-sm text-gray-500">
            Ranking
        </p>
        <h2 class="text-4xl font-bold mt-3">
            #{{ $rank }}
        </h2>
    </div>

    {{-- Approved --}}
    <div class="bg-white rounded-3xl shadow-sm p-6">
        <p class="text-sm text-gray-500">
            Skill Approved
        </p>
        <h2 class="text-4xl font-bold text-green-600 mt-3">
            {{ $approved }}
        </h2>
    </div>

    {{-- Pending --}}
    <div class="bg-white rounded-3xl shadow-sm p-6">
        <p class="text-sm text-gray-500">
            Skill Pending
        </p>
        <h2 class="text-4xl font-bold text-yellow-500 mt-3">
            {{ $pending }}
        </h2>
    </div>

</div>
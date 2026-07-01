@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-8">

    <h1 class="text-3xl font-bold mb-8">
        Dashboard Admin
    </h1>

    {{-- Statistik --}}
    <div class="grid md:grid-cols-4 gap-6">
        <div class="bg-white rounded-3xl shadow-sm p-6">
            <p class="text-gray-500">
                Mahasiswa
            </p>
            <h2 class="text-4xl font-bold mt-3">
                {{ $totalStudents }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6">
            <p class="text-gray-500">
                Pending
            </p>
            <h2 class="text-4xl font-bold text-yellow-600 mt-3">
                {{ $pendingSkills }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6">
            <p class="text-gray-500">
                Approved
            </p>
            <h2 class="text-4xl font-bold text-green-600 mt-3">
                {{ $approvedSkills }}
            </h2>
        </div>

        <div class="bg-white rounded-3xl shadow-sm p-6">
            <p class="text-gray-500">
                Total XP
            </p>
            <h2 class="text-4xl font-bold text-[#7c3aed] mt-3">
                {{ number_format($totalXp) }}
            </h2>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="bg-white rounded-3xl shadow-sm mt-8 p-6">
        <h2 class="text-xl font-bold mb-5">
            Pengajuan Skill Terbaru
        </h2>

        @forelse($latestSkills as $skill)
            <div class="flex justify-between items-center border-b py-4">
                <div>
                    <p class="font-semibold">
                        {{ $skill->name }}
                    </p>
                    <p class="text-gray-500 text-sm">
                        {{ $skill->studentProfile->user->name }}
                    </p>
                </div>
                <span class="text-sm">
                    {{ ucfirst($skill->status) }}
                </span>
            </div>
        @empty
            <p class="text-gray-500">
                Belum ada pengajuan.
            </p>
        @endforelse
    </div>

</div>
@endsection
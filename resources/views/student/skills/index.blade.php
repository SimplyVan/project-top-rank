@extends('layouts.student')

@section('title', 'Skill & Karya')

@section('content')
<div class="space-y-8">

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 rounded-2xl p-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-[#7c3aed] uppercase">
                Kompetensi
            </p>
            <h1 class="text-4xl font-bold mt-2">
                Skill & Karya
            </h1>
            <p class="text-gray-500 mt-2">
                Ajukan skill, sertifikat, dan portofolio untuk mendapatkan XP.
            </p>
        </div>

        <button onclick="openModal()" 
                class="bg-[#7c3aed] hover:bg-[#6d28d9] text-white px-6 py-3 rounded-2xl font-semibold transition">
            + Ajukan Baru
        </button>
    </div>

    {{-- Tab Navigation --}}
    @include('student.skills.tabs')

    {{-- Isi Tab Dinamis --}}
    @if(request('tab') == 'certificate')
        @include('student.skills.tabs._certificate')
    @elseif(request('tab') == 'portfolio')
        @include('student.skills.tabs._portfolio')
    @else
        @include('student.skills.tabs._skill')
    @endif

</div>

{{-- Modal Include --}}
@include('student.skills._modal')
@endsection
@extends('layouts.student')

@section('title', 'Talent Profile')

@section('content')
<div class="p-6 lg:px-10 max-w-5xl">

    {{-- Header --}}
    <header class="mb-8">
        <span class="text-xs font-bold text-[#7c3aed] uppercase tracking-wider">
            Profil
        </span>
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
            Talent Profile
        </h1>
        <p class="text-gray-500 text-sm mt-1">
            Profil profesional yang dilihat kampus & industri.
        </p>
    </header>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    {{-- Profile Completion Progress --}}
    <div class="bg-white border border-gray-100 rounded-3xl p-6 shadow-sm mb-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-sm font-bold text-gray-700">
                Kelengkapan Profil
            </h3>
            <span class="text-sm font-black text-[#7c3aed]">
                11%
            </span>
        </div>

        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
            <div class="bg-gradient-to-r from-[#7c3aed] via-[#ec4899] to-[#f97316] h-full rounded-full"
                 style="width: 11%">
            </div>
        </div>
    </div>

    {{-- Form Edit Profile --}}
    <div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-sm">
        <form action="{{ route('student.profile.update') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nama Lengkap --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name', Auth::user()->name) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                </div>

                {{-- NIM --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        NIM
                    </label>
                    <input type="text" 
                           value="{{ Auth::user()->profile->nim }}"
                           readonly
                           class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-gray-500 cursor-not-allowed">
                </div>

                {{-- Fakultas --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Fakultas
                    </label>
                    <input type="text" 
                           name="faculty" 
                           value="{{ old('faculty', Auth::user()->profile->faculty) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                </div>

                {{-- Program Studi --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Program Studi
                    </label>
                    <input type="text" 
                           name="study_program" 
                           value="{{ old('study_program', Auth::user()->profile->study_program) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                </div>

                {{-- Angkatan --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Angkatan
                    </label>
                    <input type="number" 
                           name="entry_year" 
                           value="{{ old('entry_year', Auth::user()->profile->entry_year) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                </div>

                {{-- Nomor HP --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        Nomor HP
                    </label>
                    <input type="text" 
                           name="phone" 
                           value="{{ old('phone', Auth::user()->profile->phone) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                </div>
            </div>

            {{-- Bio --}}
            <div class="mt-6">
                <label class="block text-sm font-bold text-gray-700 mb-2">
                    Bio
                </label>
                <textarea name="bio" 
                          rows="5" 
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:border-[#7c3aed] focus:ring-[#7c3aed]">{{ old('bio', Auth::user()->profile->bio) }}</textarea>
            </div>

            {{-- Submit Button --}}
            <div class="flex justify-end mt-8">
                <button type="submit" 
                        class="bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold px-8 py-3 rounded-xl transition duration-200 shadow-md hover:shadow-lg">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
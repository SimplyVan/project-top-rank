@extends('layouts.student')

@section('title', 'Leaderboard')

@section('content')
<div class="p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold">
            🏆 Leaderboard Mahasiswa
        </h1>
        <p class="text-gray-500 mt-2">
            Peringkat berdasarkan total XP.
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-5">
                        Rank
                    </th>
                    <th class="text-left p-5">
                        Mahasiswa
                    </th>
                    <th class="text-left p-5">
                        Program Studi
                    </th>
                    <th class="text-right p-5">
                        XP
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaderboards as $index => $student)
                    <tr class="border-t">
                        <td class="p-5">
                            @if($index == 0)
                                🥇
                            @elseif($index == 1)
                                🥈
                            @elseif($index == 2)
                                🥉
                            @else
                                {{ $index + 1 }}
                            @endif
                        </td>
                        <td class="p-5">
                            <div class="font-semibold">
                                {{ $student->user->name }}
                            </div>
                        </td>
                        <td class="p-5">
                            {{ $student->study_program }}
                        </td>
                        <td class="p-5 text-right font-bold text-[#7c3aed]">
                            {{ number_format($student->xp) }} XP
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
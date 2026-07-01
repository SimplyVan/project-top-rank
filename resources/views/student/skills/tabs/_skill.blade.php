<div id="content-skill" class="tab-content">

    @if($skills->count())
        <div class="space-y-5">
            @foreach($skills as $skill)
                <div class="bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-lg transition p-6">

                    {{-- Header & Status Badge --}}
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl bg-purple-100 flex items-center justify-center">
                                @switch($skill->category)
                                    @case('Programming')
                                        <i class="fa-solid fa-code text-purple-600 text-xl"></i>
                                        @break
                                    @case('Design')
                                        <i class="fa-solid fa-palette text-pink-500 text-xl"></i>
                                        @break
                                    @case('Business')
                                        <i class="fa-solid fa-chart-line text-green-500 text-xl"></i>
                                        @break
                                    @case('Leadership')
                                        <i class="fa-solid fa-users text-orange-500 text-xl"></i>
                                        @break
                                    @case('Communication')
                                        <i class="fa-solid fa-comments text-blue-500 text-xl"></i>
                                        @break
                                    @default
                                        <i class="fa-solid fa-award text-gray-500 text-xl"></i>
                                @endswitch
                            </div>

                            <div>
                                <h2 class="font-bold text-xl">
                                    {{ $skill->name }}
                                </h2>
                                <p class="text-sm text-gray-500">
                                    {{ $skill->category }}
                                </p>
                            </div>
                        </div>

                        @if($skill->status == 'pending')
                            <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                Pending
                            </span>
                        @elseif($skill->status == 'approved')
                            <span class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                Approved
                            </span>
                        @else
                            <span class="px-4 py-2 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                Rejected
                            </span>
                        @endif
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid md:grid-cols-3 gap-5 mt-6">
                        <div>
                            <div class="text-xs text-gray-400">
                                Level
                            </div>
                            <div class="font-semibold">
                                {{ $skill->level }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-gray-400">
                                XP
                            </div>
                            <div class="font-semibold text-[#7c3aed]">
                                +{{ $skill->xp }}
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-gray-400">
                                Tanggal
                            </div>
                            <div class="font-semibold">
                                {{ $skill->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mt-6">
                        <div class="text-xs text-gray-400 mb-2">
                            Deskripsi
                        </div>
                        <p class="text-gray-600">
                            {{ $skill->description }}
                        </p>
                    </div>

                    {{-- Footer & Action Buttons --}}
                    <div class="flex justify-between items-center mt-8">
                        @if($skill->proof_file)
                            <a href="{{ asset('storage/'.$skill->proof_file) }}"
                               target="_blank"
                               class="text-[#7c3aed] font-bold text-sm hover:underline">
                                <i class="fa-solid fa-file-lines mr-2"></i>
                                Lihat Bukti
                            </a>
                        @else
                            <span class="text-gray-400 text-sm italic">
                                Tidak ada bukti pendukung
                            </span>
                        @endif

                        <div class="flex gap-3">
                            <button class="px-4 py-2 rounded-xl bg-blue-50 text-blue-600 font-semibold hover:bg-blue-100">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button class="px-4 py-2 rounded-xl bg-red-50 text-red-600 font-semibold hover:bg-red-100">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-gray-100 p-16 text-center">
            <i class="fa-solid fa-award text-5xl text-gray-300 mb-5"></i>
            <h3 class="font-bold text-xl">
                Belum ada Skill
            </h3>
            <p class="text-gray-500 mt-2">
                Klik <b>Ajukan Baru</b> untuk menambahkan skill pertama.
            </p>
        </div>
    @endif

</div>
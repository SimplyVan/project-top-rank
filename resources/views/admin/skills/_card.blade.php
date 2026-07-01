@if($skills->count())
    <div class="grid lg:grid-cols-2 gap-6">
        @foreach($skills as $skill)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 hover:shadow-lg transition">
                
                {{-- Header --}}
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            {{ $skill->name }}
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $skill->category }} • {{ $skill->level }}
                        </p>
                    </div>

                    @if($skill->status == 'pending')
                        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                            Pending
                        </span>
                    @elseif($skill->status == 'approved')
                        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                            Approved
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                            Rejected
                        </span>
                    @endif
                </div>

                {{-- Mahasiswa --}}
                <div class="mt-6 space-y-2">
                    <div class="flex items-center gap-2 text-gray-600">
                        👤 
                        <span>
                            {{ $skill->studentProfile->user->name }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        📅 
                        <span>
                            {{ $skill->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- XP --}}
                <div class="mt-6 flex justify-between items-center">
                    <div>
                        <p class="text-xs text-gray-400">
                            XP
                        </p>
                        <p class="font-bold text-lg text-[#7c3aed]">
                            {{ $skill->xp }}
                        </p>
                    </div>

                    <button type="button"
                        class="btn-detail bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold px-5 py-2 rounded-xl"
                        data-id="{{ $skill->id }}"
                        data-student="{{ $skill->studentProfile->user->name }}"
                        data-skill="{{ $skill->name }}"
                        data-category="{{ $skill->category }}"
                        data-level="{{ $skill->level }}"
                        data-description="{{ $skill->description }}"
                        data-status="{{ $skill->status }}"
                        data-xp="{{ $skill->xp }}"
                        data-note="{{ $skill->admin_note }}"
                        data-proof="{{ $skill->proof_file }}">
                        Detail
                    </button>
                </div>

            </div>
        @endforeach
    </div>
@else
    <div class="bg-white rounded-3xl border border-gray-100 p-16 text-center">
        <div class="text-6xl mb-5">
            📂
        </div>
        <h2 class="text-2xl font-bold">
            Belum Ada Pengajuan Skill
        </h2>
        <p class="text-gray-500 mt-3">
            Saat mahasiswa mengirimkan pengajuan skill, data akan muncul di halaman ini.
        </p>
    </div>
@endif
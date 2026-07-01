@if($certificates->count())

    <div class="grid lg:grid-cols-2 gap-6">

        @foreach($certificates as $certificate)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6">

                {{-- Header --}}
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            {{ $certificate->title }}
                        </h2>
                        <p class="text-gray-500 mt-1">
                            {{ $certificate->issuer }}
                        </p>
                        <p class="text-sm text-gray-400 mt-1">
                            {{ \Carbon\Carbon::parse($certificate->issue_date)->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($certificate->status == 'approved')
                            bg-green-100 text-green-700
                        @elseif($certificate->status == 'rejected')
                            bg-red-100 text-red-700
                        @else
                            bg-yellow-100 text-yellow-700
                        @endif">
                        {{ ucfirst($certificate->status) }}
                    </span>
                </div>

                {{-- XP --}}
                <div class="mt-6">
                    <p class="text-gray-500 text-sm">
                        XP Diperoleh
                    </p>
                    <p class="text-2xl font-bold text-[#7c3aed]">
                        +{{ $certificate->xp }}
                    </p>
                </div>

                {{-- Deskripsi --}}
                @if($certificate->description)
                    <div class="mt-5">
                        <p class="text-sm text-gray-600">
                            {{ Str::limit($certificate->description, 120) }}
                        </p>
                    </div>
                @endif

                {{-- File --}}
                @if($certificate->certificate_file)
                    <div class="mt-6">
                        <a href="{{ asset('storage/' . $certificate->certificate_file) }}"
                           target="_blank"
                           class="text-[#7c3aed] font-semibold hover:underline">
                            📄 Lihat Sertifikat
                        </a>
                    </div>
                @endif

                {{-- Action --}}
                <div class="flex justify-end gap-3 mt-8">
                    <button class="px-5 py-2 rounded-xl border border-gray-300 hover:bg-gray-100 font-semibold">
                        Edit
                    </button>

                    <form action="{{ route('student.certificates.destroy', $certificate) }}" 
                          method="POST" 
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini?')">
                        @csrf
                        @method('DELETE')
                        
                        <button type="submit" class="px-5 py-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-semibold">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>
        @endforeach

    </div>

@else

    <div class="bg-white rounded-3xl p-16 text-center">
        <div class="text-6xl">
            📜
        </div>
        <h2 class="text-3xl font-bold mt-6">
            Belum Ada Sertifikat
        </h2>
        <p class="text-gray-500 mt-3">
            Klik tombol <b>Ajukan Baru</b> untuk mengunggah sertifikat pertama.
        </p>
    </div>

@endif
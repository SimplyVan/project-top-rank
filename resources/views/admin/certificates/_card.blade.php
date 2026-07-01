@foreach($certificates as $certificate)

<div class="bg-white rounded-3xl shadow-sm p-6">

    <h2 class="text-xl font-bold">

        {{ $certificate->title }}

    </h2>

    <p class="text-gray-500 mt-2">

        {{ $certificate->studentProfile->user->name }}

    </p>

    <button
        class="btn-detail mt-6 bg-[#7c3aed] text-white px-5 py-2 rounded-xl">

        Detail

    </button>

</div>

@endforeach
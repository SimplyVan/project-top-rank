<div id="submitModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto p-6">

    <div class="bg-white rounded-3xl w-full max-w-4xl max-h-[90vh] overflow-y-auto p-8 relative">

        <button onclick="closeModal()" class="absolute top-6 right-6 text-gray-500 hover:text-black">
            ✕
        </button>

        <div id="modalContent">
            @if(request('tab') == 'certificate')
                @include('student.skills.forms.certificate')
            @elseif(request('tab') == 'portfolio')
                @include('student.skills.forms.portfolio')
            @else
                @include('student.skills.forms.skill')
            @endif
        </div>

    </div>

</div>

<script>
    function openModal() {
        const modal = document.getElementById('submitModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('submitModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }
</script>
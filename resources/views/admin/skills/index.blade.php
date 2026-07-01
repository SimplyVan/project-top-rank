@extends('layouts.admin')

@section('title', 'Verifikasi Skill')

@section('content')

<div class="p-8 space-y-6">

    {{-- Filter --}}
    @include('admin.skills._filter')

    {{-- Card Skill --}}
    @include('admin.skills._card')

</div>

{{-- Modal --}}
@include('admin.skills._modal')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('skillModal');
    const verifyForm = document.getElementById('verifyForm');

    document.querySelectorAll('.btn-detail').forEach(button => {

        button.addEventListener('click', function () {

            document.getElementById('modal-student').textContent = this.dataset.student;
            document.getElementById('modal-skill').textContent = this.dataset.skill;
            document.getElementById('modal-category').textContent = this.dataset.category;
            document.getElementById('modal-level').textContent = this.dataset.level;
            document.getElementById('modal-description').textContent = this.dataset.description;
            document.getElementById('modal-status').textContent = this.dataset.status;
            document.getElementById('modal-current-xp').textContent = this.dataset.xp;

            // Bagian yang diperbaiki
            const noteField = document.querySelector('textarea[name="admin_note"]');
            if (noteField) {
                noteField.value = this.dataset.note ?? '';
            }

            const proof = document.getElementById('modal-proof');

            if (this.dataset.proof) {
                proof.href = "/storage/" + this.dataset.proof;
                proof.textContent = "Lihat Bukti";
            } else {
                proof.removeAttribute('href');
                proof.textContent = "Tidak ada bukti";
            }

            verifyForm.action = "/admin/skills/" + this.dataset.id + "/verify";

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

    });

    window.closeSkillModal = function () {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    };

});
</script>

@endsection
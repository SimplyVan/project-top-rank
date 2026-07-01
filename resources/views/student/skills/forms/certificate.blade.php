<div id="certificateForm">

    <h2 class="text-3xl font-bold mb-8">
        Upload Sertifikat
    </h2>

    <form method="POST" 
          action="{{ route('student.certificates.store') }}" 
          enctype="multipart/form-data" 
          class="space-y-6">
          
        @csrf

        <div>
            <label class="block font-semibold mb-2">
                Nama Sertifikat
            </label>
            <input type="text" 
                   name="title" 
                   class="w-full border rounded-xl p-3" 
                   placeholder="Contoh: Laravel Fundamental">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Penyelenggara
            </label>
            <input type="text" 
                   name="issuer" 
                   class="w-full border rounded-xl p-3" 
                   placeholder="Dicoding / Coursera / Google">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Tanggal Sertifikat
            </label>
            <input type="date" 
                   name="issue_date" 
                   class="w-full border rounded-xl p-3">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Deskripsi
            </label>
            <textarea name="description" 
                      rows="4" 
                      class="w-full border rounded-xl p-3"></textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Upload Sertifikat
            </label>
            <input type="file" 
                   name="certificate_file" 
                   class="w-full border rounded-xl p-3" 
                   accept=".pdf,.jpg,.jpeg,.png">
        </div>

        <div class="flex justify-end gap-3 pt-6">
            <button type="button" 
                    onclick="closeModal()" 
                    class="px-6 py-3 rounded-xl border border-gray-300 hover:bg-gray-100 font-semibold">
                Batal
            </button>

            <button type="button" 
                    onclick="alert('Tombol bekerja')" 
                    class="px-6 py-3 rounded-xl bg-[#7c3aed] text-white font-semibold">
                Upload Sertifikat
            </button>
        </div>

    </form>

</div>
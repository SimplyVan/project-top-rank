<div id="skillForm">

    <h2 class="text-2xl font-extrabold text-gray-900 mb-1">
        Ajukan Skill
    </h2>

    <p class="text-gray-500 text-sm mb-8">
        Lengkapi informasi skill yang ingin kamu ajukan.
    </p>

    <form action="{{ route('student.skills.store') }}" 
          method="POST" 
          enctype="multipart/form-data" 
          class="space-y-6">
          
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Nama Skill <span class="text-red-500">*</span>
            </label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   placeholder="Contoh : Laravel" 
                   class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">

            @error('name')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Kategori <span class="text-red-500">*</span>
            </label>
            <select name="category" 
                    required 
                    class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                <option value="">Pilih Kategori</option>
                <option value="Programming">Programming</option>
                <option value="Design">Design</option>
                <option value="Business">Business</option>
                <option value="Leadership">Leadership</option>
                <option value="Communication">Communication</option>
                <option value="Language">Language</option>
                <option value="Data Science">Data Science</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            @error('category')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Level <span class="text-red-500">*</span>
            </label>
            <select name="level" 
                    required 
                    class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">
                <option value="">Pilih Level</option>
                <option value="Beginner">Beginner</option>
                <option value="Intermediate">Intermediate</option>
                <option value="Advanced">Advanced</option>
            </select>

            @error('level')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Deskripsi <span class="text-red-500">*</span>
            </label>
            <textarea name="description" 
                      rows="5" 
                      required 
                      placeholder="Jelaskan kemampuan dan pengalamanmu..." 
                      class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">{{ old('description') }}</textarea>

            @error('description')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">
                Bukti Pendukung <span class="text-gray-400">(Opsional)</span>
            </label>    
            <input type="file" 
                   name="proof_file" 
                   accept=".pdf,.jpg,.jpeg,.png" 
                   class="block w-full rounded-lg border border-gray-200 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-[#7c3aed] file:px-4 file:py-2 file:text-white file:font-semibold hover:file:bg-[#6d28d9]">
            <p class="text-xs text-gray-400 mt-2">
                Format: PDF, JPG, JPEG, PNG (Maks. 5 MB)
            </p>

            @error('proof_file')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-6">
            <button type="button" 
                    onclick="closeModal()" 
                    class="px-6 py-3 rounded-xl border border-gray-300 hover:bg-gray-100 font-semibold">
                Batal
            </button>

            <button type="submit" 
                    class="px-6 py-3 rounded-xl bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold">
                Kirim Pengajuan
            </button>
        </div>

    </form>

</div>
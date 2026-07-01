<div id="portfolioForm">

    <h2 class="text-3xl font-bold mb-8">
        Upload Portofolio
    </h2>

    <form method="POST" 
          action="{{ route('student.portfolios.store') }}" 
          enctype="multipart/form-data" 
          class="space-y-6">
          
        @csrf

        <div>
            <label class="block font-semibold mb-2">
                Nama Project
            </label>
            <input type="text" 
                   name="title" 
                   placeholder="Contoh: Website E-Commerce Laravel" 
                   class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Deskripsi
            </label>
            <textarea name="description" 
                      rows="5" 
                      placeholder="Jelaskan project yang telah dibuat, teknologi yang digunakan, dan kontribusi Anda pada project tersebut." 
                      class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]"></textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Link Github
            </label>
            <input type="url" 
                   name="github" 
                   placeholder="https://github.com/username/project" 
                   class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Link Demo
            </label>
            <input type="url" 
                   name="demo" 
                   placeholder="https://project-demo.vercel.app" 
                   class="w-full rounded-xl border-gray-200 focus:border-[#7c3aed] focus:ring-[#7c3aed]">
        </div>

        <div>
            <label class="block font-semibold mb-2">
                Thumbnail
            </label>
            <input type="file" 
                   name="thumbnail" 
                   class="w-full border rounded-xl p-3" 
                   accept=".jpg,.jpeg,.png">
        </div>

        <div class="flex justify-end gap-3 pt-6">
            <button type="button" 
                    onclick="closeModal()" 
                    class="px-6 py-3 rounded-xl border border-gray-300 hover:bg-gray-100 font-semibold">
                Batal
            </button>

            <button type="submit" 
                    onclick="console.log('submit ditekan')" 
                    class="px-6 py-3 rounded-xl bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold">
                Upload Portofolio
            </button>
        </div>

    </form>

</div>
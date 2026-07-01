<div id="skillModal"
    class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 overflow-y-auto p-6">

    <div class="bg-white rounded-3xl w-full max-w-4xl max-h-[90vh] overflow-hidden">

        {{-- Header --}}
        <div class="flex justify-between items-center border-b px-8 py-6">
            <h2 class="text-2xl font-bold">
                Detail Verifikasi Skill
            </h2>
            <button type="button"
                onclick="closeSkillModal()"
                class="text-2xl text-gray-500 hover:text-black">
                ✕
            </button>
        </div>

        {{-- Body --}}
        <div class="overflow-y-auto max-h-[75vh] p-8">
            <form id="verifyForm" method="POST">
                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">

                    <div>
                        <label class="text-sm text-gray-500">
                            Mahasiswa
                        </label>
                        <p id="modal-student" class="font-bold text-lg mt-1"></p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">
                            Skill
                        </label>
                        <p id="modal-skill" class="font-bold text-lg mt-1"></p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">
                            Kategori
                        </label>
                        <p id="modal-category"></p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">
                            Level
                        </label>
                        <p id="modal-level"></p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">
                            Status
                        </label>
                        <p id="modal-status"></p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-500">
                            XP Saat Ini
                        </label>
                        <p id="modal-current-xp"></p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-500">
                            Deskripsi
                        </label>
                        <p id="modal-description" class="mt-2 text-gray-700 leading-relaxed"></p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-500">
                            Bukti Pendukung
                        </label>
                        <div class="mt-2">
                            <a id="modal-proof"
                                href="#"
                                target="_blank"
                                class="text-[#7c3aed] font-semibold hover:underline">
                                Lihat Bukti
                            </a>
                        </div>
                    </div>

                    <div class="md:col-span-2 border-t pt-6">
                        <h3 class="font-bold text-lg mb-5">
                            Verifikasi Admin
                        </h3>
                        <div class="space-y-5">
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    XP yang diberikan
                                </label>
                                <input type="number"
                                    name="xp"
                                    value="50"
                                    min="0"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold mb-2">
                                    Catatan Admin
                                </label>
                                <textarea name="admin_note"
                                    rows="4"
                                    class="w-full rounded-xl border border-gray-200 px-4 py-3"
                                    placeholder="Masukkan catatan jika diperlukan..."></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8 border-t pt-6">
                    <button type="submit"
                        name="action"
                        value="reject"
                        class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl">
                        Reject
                    </button>
                    <button type="submit"
                        name="action"
                        value="approve"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-3 rounded-xl">
                        Approve
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
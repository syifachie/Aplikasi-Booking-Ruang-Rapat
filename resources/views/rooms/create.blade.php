<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Tambah Ruang Rapat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Lengkapi informasi ruang rapat baru
            </p>
        </div>

        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
            Kembali
        </a>
    </x-slot>

    <div class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl">
        <form action="{{ route('rooms.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <!-- Box Upload Foto Ruangan (Bisa Lebih dari 1 Foto) -->
            <div>
                <label class="block text-xs font-semibold text-[#00336C] mb-1">
                    Foto Ruangan (Bisa pilih lebih dari 1) <span class="text-red-600">*</span>
                </label>

                <label for="photos"
                       id="photo-dropzone"
                       class="block w-full rounded-xl border-2 border-dashed border-slate-300 bg-[#F4F8FC]/60 hover:border-[#0093DD] hover:bg-[#F4F8FC] transition cursor-pointer p-4">
                    <input type="file"
                           id="photos"
                           name="photos[]"
                           accept="image/png,image/jpeg,image/webp"
                           multiple
                           required
                           onchange="previewRoomPhotos(this)"
                           class="sr-only">

                    <!-- Tampilan Default Box Upload -->
                    <div id="photo-placeholder" class="flex flex-col items-center justify-center text-center py-4">
                        <div class="w-11 h-11 rounded-xl bg-white border border-slate-200 text-[#00336C] flex items-center justify-center mb-2.5 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <div class="text-xs font-semibold text-[#00336C]">
                            Klik untuk memilih satu atau beberapa foto ruangan
                        </div>
                        <div class="text-[11px] text-slate-500 mt-1">
                            Tahan Ctrl / Shift untuk pilih banyak foto • JPG, JPEG, PNG, atau WEBP
                        </div>
                    </div>

                    <!-- Preview Beberapa Foto di Dalam Box -->
                    <div id="photo-preview-wrapper" class="hidden">
                        <div id="photo-preview-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-3"></div>
                        <div class="mt-3 pt-2.5 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-600">
                            <span id="photo-count" class="font-medium text-[#00336C]"></span>
                            <span class="text-[#0093DD] font-medium shrink-0 ml-2">Tambah / ganti foto</span>
                        </div>
                    </div>
                </label>

                <x-input-error :messages="$errors->get('photos')" class="mt-1 text-xs" />
                <x-input-error :messages="$errors->get('photos.*')" class="mt-1 text-xs" />
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Nama Ruangan <span class="text-red-600">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Ruang Rapat Anggrek"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs" />
            </div>

            <div>
                <label for="location" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Lokasi <span class="text-red-600">*</span>
                </label>
                <input type="text"
                       id="location"
                       name="location"
                       value="{{ old('location') }}"
                       required
                       placeholder="Contoh: Lantai 2 - Ruang Utama"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                <x-input-error :messages="$errors->get('location')" class="mt-1 text-xs" />
            </div>

            <div>
                <label for="capacity" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Kapasitas (Orang) <span class="text-red-600">*</span>
                </label>
                <input type="number"
                       id="capacity"
                       name="capacity"
                       min="1"
                       max="1000"
                       step="1"
                       value="{{ old('capacity') }}"
                       required
                       placeholder="Contoh: 10"
                       class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                <x-input-error :messages="$errors->get('capacity')" class="mt-1 text-xs" />
            </div>

            <div>
                <label for="facilities" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Fasilitas <span class="text-red-600">*</span>
                </label>
                <textarea id="facilities"
                          name="facilities"
                          rows="3"
                          required
                          placeholder="Contoh: Proyektor, AC, Whiteboard, HDMI"
                          class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">{{ old('facilities') }}</textarea>
                <x-input-error :messages="$errors->get('facilities')" class="mt-1 text-xs" />
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-[#00336C] focus:ring-[#0093DD]">
                    <span class="text-xs font-medium text-slate-700">Ruangan Aktif</span>
                </label>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition cursor-pointer">
                    Simpan Ruangan
                </button>
                <a href="{{ route('rooms.index') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-medium hover:bg-slate-50 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        function previewRoomPhotos(input) {
            const placeholder = document.getElementById('photo-placeholder');
            const previewWrapper = document.getElementById('photo-preview-wrapper');
            const previewGrid = document.getElementById('photo-preview-grid');
            const countEl = document.getElementById('photo-count');

            previewGrid.innerHTML = '';

            if (input.files && input.files.length > 0) {
                const files = Array.from(input.files);
                countEl.textContent = files.length + ' foto dipilih';
                placeholder.classList.add('hidden');
                previewWrapper.classList.remove('hidden');

                files.forEach(function (file, index) {
                    const card = document.createElement('div');
                    card.className = 'rounded-lg border border-slate-200 bg-white p-1.5';

                    const img = document.createElement('img');
                    img.alt = 'Preview Foto ' + (index + 1);
                    img.className = 'w-full h-28 object-cover rounded-md block';

                    const caption = document.createElement('div');
                    caption.textContent = file.name;
                    caption.className = 'mt-1 text-[11px] text-slate-600 truncate';

                    const reader = new FileReader();
                    reader.onload = function (e) {
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);

                    card.appendChild(img);
                    card.appendChild(caption);
                    previewGrid.appendChild(card);
                });
            } else {
                countEl.textContent = '';
                previewWrapper.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }
        }
    </script>
</x-app-layout>
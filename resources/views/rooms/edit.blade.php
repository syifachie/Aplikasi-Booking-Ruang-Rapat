<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Edit Ruang Rapat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Perbarui informasi dan status ruang rapat
            </p>
        </div>

        <a href="{{ route('rooms.index') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
            Kembali
        </a>
    </x-slot>

    <?php
        $resolveStoredPhotoUrl = function (?string $photo): ?string {
            if (empty($photo)) {
                return null;
            }

            if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')) {
                return $photo;
            }

            $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', ltrim($photo, '/')), '/');
            $relativePath = str_starts_with($cleanPath, 'images/')
                ? $cleanPath
                : 'storage/' . $cleanPath;

            return asset($relativePath);
        };

        $existingPhotos = [];

        if (! empty($room->photos) && is_array($room->photos)) {
            $existingPhotos = array_merge($existingPhotos, $room->photos);
        } elseif (! empty($room->photos) && is_string($room->photos)) {
            $decoded = json_decode($room->photos, true);
            if (is_array($decoded)) {
                $existingPhotos = array_merge($existingPhotos, $decoded);
            }
        }

        if (! empty($room->photo) && ! in_array($room->photo, $existingPhotos, true)) {
            array_unshift($existingPhotos, $room->photo);
        }

        $existingPhotos = array_values(array_unique(array_filter($existingPhotos, function ($item) {
            return ! empty($item) && is_string($item);
        })));

        $hasAnyPhoto = count($existingPhotos) > 0;
        $firstPhotoUrl = $hasAnyPhoto ? $resolveStoredPhotoUrl($existingPhotos[0]) : null;
    ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6 max-w-2xl">
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                <div class="font-semibold mb-1">Periksa kembali isian form:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rooms.update', $room) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Box Upload Foto Ruangan (Bisa Lebih dari 1 Foto) -->
            <div>
                <label class="block text-xs font-semibold text-[#00336C] mb-1">
                    Foto Ruangan (Bisa pilih lebih dari 1) @if (! $hasAnyPhoto) <span class="text-red-600">*</span> @endif
                </label>

                <label for="photos"
                       id="photo-dropzone"
                       class="block w-full rounded-xl border-2 border-dashed border-slate-300 bg-[#F4F8FC]/60 hover:border-[#0093DD] hover:bg-[#F4F8FC] transition cursor-pointer p-4">
                    <input type="file"
                           id="photos"
                           name="photos[]"
                           accept="image/png,image/jpeg,image/webp"
                           multiple
                           {{ ! $hasAnyPhoto ? 'required' : '' }}
                           onchange="previewRoomPhotos(this)"
                           class="sr-only">

                    <!-- Tampilan Jika Sudah Ada Foto Tersimpan -->
                    <div id="photo-preview-wrapper" class="{{ $hasAnyPhoto ? '' : 'hidden' }}">
                        <img id="photo-preview"
                             src="{{ $firstPhotoUrl ?? '' }}"
                             alt="Foto {{ $room->name }}"
                             class="w-full h-52 object-cover rounded-lg border border-slate-200">
                        <div class="mt-2.5 flex items-center justify-between text-xs text-slate-600">
                            <span id="photo-filename" class="truncate font-medium text-[#00336C]">
                                {{ $hasAnyPhoto ? (count($existingPhotos) . ' foto tersimpan (' . basename($existingPhotos[0]) . ')') : '' }}
                            </span>
                            <span class="text-[#0093DD] font-medium shrink-0 ml-2">Tambah / ganti foto</span>
                        </div>
                    </div>

                    <!-- Tampilan Default Box Upload Jika Belum Ada Foto -->
                    <div id="photo-placeholder" class="{{ $hasAnyPhoto ? 'hidden' : 'flex' }} flex-col items-center justify-center text-center py-4">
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
                </label>

                <x-input-error :messages="$errors->get('photos')" class="mt-1 text-xs" />
                <x-input-error :messages="$errors->get('photos.*')" class="mt-1 text-xs" />

                <!-- Preview Foto Baru yang Dipilih -->
                <div id="new-photos-preview-box" class="hidden mt-3">
                    <div class="text-xs font-semibold text-[#00336C] mb-1.5">
                        Foto Baru yang Akan Ditambahkan (<span id="new-photos-count">0</span>)
                    </div>
                    <div id="new-photos-grid" class="grid grid-cols-2 sm:grid-cols-3 gap-2.5"></div>
                </div>

                <!-- Daftar Foto Lama yang Sudah Tersimpan -->
                <?php if ($hasAnyPhoto): ?>
                    <div class="mt-3">
                        <div class="text-xs font-semibold text-[#00336C] mb-1.5">
                            Foto Tersimpan Saat Ini (Centang untuk menghapus foto tertentu)
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                            <?php foreach ($existingPhotos as $idx => $savedPath): ?>
                                <?php $savedUrl = $resolveStoredPhotoUrl($savedPath); ?>
                                <div class="rounded-lg border border-slate-200 bg-slate-50 p-1.5">
                                    <img src="<?php echo e($savedUrl); ?>"
                                         alt="Foto <?php echo e($room->name); ?> <?php echo ($idx + 1); ?>"
                                         class="w-full h-24 object-cover rounded-md block">
                                    <label class="mt-1.5 flex items-center gap-1.5 text-[11px] text-red-600 cursor-pointer select-none">
                                        <input type="checkbox"
                                               name="remove_photos[]"
                                               value="<?php echo e($savedPath); ?>"
                                               class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                        <span>Hapus foto</span>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Nama Ruangan <span class="text-red-600">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $room->name) }}"
                       required
                       placeholder="Contoh: Ruang Rapat Melati"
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
                       value="{{ old('location', $room->location) }}"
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
                       value="{{ old('capacity', $room->capacity) }}"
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
                          class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">{{ old('facilities', $room->facilities) }}</textarea>
                <x-input-error :messages="$errors->get('facilities')" class="mt-1 text-xs" />
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', $room->is_active) ? 'checked' : '' }}
                           class="rounded border-slate-300 text-[#00336C] focus:ring-[#0093DD]">
                    <span class="text-xs font-medium text-slate-700">Ruangan Aktif</span>
                </label>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition cursor-pointer">
                    Simpan Perubahan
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
            const previewImg = document.getElementById('photo-preview');
            const filenameEl = document.getElementById('photo-filename');
            const newBox = document.getElementById('new-photos-preview-box');
            const newGrid = document.getElementById('new-photos-grid');
            const newCount = document.getElementById('new-photos-count');

            newGrid.innerHTML = '';

            if (input.files && input.files.length > 0) {
                const files = Array.from(input.files);

                placeholder.classList.add('hidden');
                placeholder.classList.remove('flex');
                previewWrapper.classList.remove('hidden');

                if (files.length === 1) {
                    filenameEl.textContent = files[0].name;
                } else {
                    filenameEl.textContent = files.length + ' foto baru dipilih (' + files[0].name + ')';
                }

                const firstReader = new FileReader();
                firstReader.onload = function (e) {
                    previewImg.src = e.target.result;
                };
                firstReader.readAsDataURL(files[0]);

                newCount.textContent = files.length;
                newBox.classList.remove('hidden');

                files.forEach(function (file, index) {
                    const card = document.createElement('div');
                    card.className = 'rounded-lg border border-slate-200 bg-white p-1.5';

                    const img = document.createElement('img');
                    img.alt = 'Foto baru ' + (index + 1);
                    img.className = 'w-full h-24 object-cover rounded-md block';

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
                    newGrid.appendChild(card);
                });
            } else {
                newBox.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Kelola Ruangan
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Tambah, ubah, dan atur status aktif ruang rapat
            </p>
        </div>

        @if (Route::has('rooms.create'))
            <a href="{{ route('rooms.create') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
                + Tambah Ruangan
            </a>
        @endif
    </x-slot>

    <!-- Notifikasi Status / Error -->
    @if (session('status'))
        <div class="mb-5 rounded-xl border border-[#0093DD]/30 bg-[#EBF5FF] px-4 py-3 text-sm text-[#00336C]">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @php
        $bannerSlides = collect();

        foreach ($rooms as $item) {
            if (! empty($item->photo)) {
                $bannerSlides->push([
                    'url'      => asset('storage/' . $item->photo),
                    'name'     => $item->name,
                    'location' => $item->location ?? 'Ruang Rapat',
                    'capacity' => $item->capacity ?? null,
                ]);
            }
        }
    @endphp

    <!-- Banner Slider Foto Ruangan di Bagian Atas -->
    @if ($bannerSlides->isNotEmpty())
        <div id="top-room-slider"
             class="mb-7 w-full h-64 sm:h-72 rounded-2xl overflow-hidden relative border border-slate-200 bg-[#F4F8FC] shadow-2xs"
             data-current="0"
             data-total="{{ $bannerSlides->count() }}">
            @foreach ($bannerSlides as $index => $slide)
                <div class="banner-slide w-full h-full relative {{ $index === 0 ? 'block' : 'hidden' }}">
                    <img src="{{ $slide['url'] }}"
                         alt="Foto {{ $slide['name'] }}"
                         class="w-full h-full object-cover select-none">

                    <!-- Gradasi Halus di Bawah agar Teks Jelas -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-slate-900/15 to-transparent"></div>

                    <div class="absolute bottom-4 left-5 right-14 text-white">
                        <div class="text-xs font-medium text-white/85">
                            {{ $slide['location'] }}
                            @if (! empty($slide['capacity']))
                                • {{ $slide['capacity'] }} Orang
                            @endif
                        </div>
                        <h3 class="text-lg sm:text-xl font-bold leading-snug mt-0.5">
                            {{ $slide['name'] }}
                        </h3>
                    </div>
                </div>
            @endforeach

            @if ($bannerSlides->count() > 1)
                <!-- Tombol Kiri (<) -->
                <button type="button"
                        onclick="slideBanner(-1)"
                        aria-label="Slide foto sebelumnya"
                        class="absolute left-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-[#00336C] shadow-md flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                    </svg>
                </button>

                <!-- Tombol Kanan (>) -->
                <button type="button"
                        onclick="slideBanner(1)"
                        aria-label="Slide foto berikutnya"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-[#0093DD] hover:bg-[#007bbd] text-white shadow-md flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                    </svg>
                </button>

                <!-- Indikator Titik -->
                <div class="absolute bottom-4 right-5 flex items-center gap-1.5 bg-slate-900/40 px-2.5 py-1.5 rounded-full">
                    @foreach ($bannerSlides as $index => $slide)
                        <button type="button"
                                onclick="goToBanner({{ $index }})"
                                aria-label="Ke slide {{ $index + 1 }}"
                                class="banner-dot w-2 h-2 rounded-full transition cursor-pointer {{ $index === 0 ? 'bg-white scale-110' : 'bg-white/50 hover:bg-white/80' }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Grid Kartu Daftar Ruangan di Bawah -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($rooms as $room)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-2xs hover:shadow-sm transition">
                <div>
                    <!-- Foto Ruangan di Bagian Atas Kartu (Ukuran Seragam) -->
                    <div class="w-full h-52 bg-[#F4F8FC] border-b border-slate-100 overflow-hidden">
                        @if (! empty($room->photo))
                            <img src="{{ asset('storage/' . $room->photo) }}"
                                 alt="Foto {{ $room->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                                <svg class="w-8 h-8 mb-1.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                                <span class="text-xs font-medium">No Photo</span>
                            </div>
                        @endif
                    </div>

                    <!-- Konten Informasi Ruangan -->
                    <div class="p-4">
                        <div class="flex items-center justify-between gap-2 mb-2.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-[#F4F8FC] text-[#00336C] border border-slate-200">
                                {{ $room->capacity }} Orang
                            </span>

                            @if ($room->is_active)
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#EBF5FF] text-[#00336C] border border-[#0093DD]/30">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Nonaktif
                                </span>
                            @endif
                        </div>

                        <h3 class="text-base font-bold text-[#00336C] leading-snug">
                            {{ $room->name }}
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            {{ $room->location ?? 'Lokasi belum diatur' }}
                        </p>

                        <p class="text-xs text-slate-600 mt-3 pt-3 border-t border-slate-100">
                            <span class="font-semibold text-slate-700">Fasilitas:</span>
                            {{ $room->facilities ?? '-' }}
                        </p>
                    </div>
                </div>

                <!-- Tombol Aksi Edit & Hapus -->
                <div class="px-4 pb-4 pt-2 flex items-center justify-end gap-3">
                    @if (Route::has('rooms.edit'))
                        <a href="{{ route('rooms.edit', $room) }}"
                           class="flex-1 text-center px-3 py-1.5 rounded-lg border border-[#00336C] text-[#00336C] text-xs font-medium hover:bg-[#00336C] hover:text-white transition">
                            Edit
                        </a>
                    @endif

                    @if (Route::has('rooms.destroy'))
                        <form action="{{ route('rooms.destroy', $room) }}"
                              method="POST"
                              class="delete-room-form flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="button"
                                    data-room-name="{{ $room->name }}"
                                    onclick="openDeleteModal(this)"
                                    class="w-full px-3 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-medium hover:bg-red-600 hover:text-white transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada data ruang rapat.
            </div>
        @endforelse
    </div>

    @if (method_exists($rooms, 'hasPages') && $rooms->hasPages())
        <div class="mt-6 bg-white rounded-xl border border-slate-200 px-4 py-3">
            {{ $rooms->links() }}
        </div>
    @endif

    <!-- Custom Message Box Konfirmasi Hapus Ruangan -->
    <div id="delete-room-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[1px] px-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="delete-modal-title">
        <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-lg p-6">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <h3 id="delete-modal-title" class="text-base font-semibold text-[#00336C]">
                        Konfirmasi Hapus Ruangan
                    </h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Yakin ingin menghapus ruang rapat <span id="delete-room-name" class="font-semibold text-slate-800">ini</span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button"
                        onclick="closeDeleteModal()"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-xs font-medium hover:bg-slate-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        id="confirm-delete-btn"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition cursor-pointer">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        function renderBannerSlide(targetIndex) {
            const slider = document.getElementById('top-room-slider');
            if (!slider) return;

            const slides = slider.querySelectorAll('.banner-slide');
            const dots = slider.querySelectorAll('.banner-dot');
            const total = slides.length;
            if (total === 0) return;

            const normalizedIndex = ((targetIndex % total) + total) % total;
            slider.setAttribute('data-current', String(normalizedIndex));

            slides.forEach((slide, idx) => {
                slide.classList.toggle('hidden', idx !== normalizedIndex);
                slide.classList.toggle('block', idx === normalizedIndex);
            });

            dots.forEach((dot, idx) => {
                const active = idx === normalizedIndex;
                dot.classList.toggle('bg-white', active);
                dot.classList.toggle('scale-110', active);
                dot.classList.toggle('bg-white/50', !active);
            });
        }

        function slideBanner(step) {
            const slider = document.getElementById('top-room-slider');
            if (!slider) return;

            const current = parseInt(slider.getAttribute('data-current') || '0', 10);
            renderBannerSlide(current + step);
        }

        function goToBanner(index) {
            renderBannerSlide(index);
        }

        let pendingDeleteForm = null;

        function openDeleteModal(button) {
            pendingDeleteForm = button.closest('form');
            const roomName = button.getAttribute('data-room-name') || 'ini';
            const modal = document.getElementById('delete-room-modal');
            const nameEl = document.getElementById('delete-room-name');

            nameEl.textContent = `"${roomName}"`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-room-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            pendingDeleteForm = null;
        }

        document.getElementById('confirm-delete-btn').addEventListener('click', function () {
            if (pendingDeleteForm) {
                pendingDeleteForm.submit();
            }
        });

        document.getElementById('delete-room-modal').addEventListener('click', function (e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</x-app-layout>
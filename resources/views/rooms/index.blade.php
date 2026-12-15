<x-app-layout>
    @php
        $updateRouteName = Route::has('rooms.update')
            ? 'rooms.update'
            : (Route::has('admin.rooms.update') ? 'admin.rooms.update' : null);

        $resolveRoomPhotoUrl = function (?string $photo): ?string {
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

        // Isi foto buatanmu sendiri per nama ruangan (huruf kecil), taruh file di public/images/rooms/...
        $customRoomPhotosByName = [
            // 'ruang rapat flamboyan' => [
            //     asset('images/rooms/flamboyan-1.jpg'),
            //     asset('images/rooms/flamboyan-2.jpg'),
            // ],
            // 'ruang rapat melati' => [
            //     asset('images/rooms/melati-1.jpg'),
            //     asset('images/rooms/melati-2.jpg'),
            // ],
        ];

        // Atau isi berdasarkan ID ruangan di database
        $customRoomPhotosById = [
            // 1 => [
            //     asset('images/rooms/room-1-a.jpg'),
            //     asset('images/rooms/room-1-b.jpg'),
            // ],
        ];

        $roomItems = is_object($rooms) && method_exists($rooms, 'items')
            ? $rooms->items()
            : (is_iterable($rooms) ? $rooms : []);

        $bannerSlides = [];
        foreach ($roomItems as $idxRoom => $rm) {
            $rawP = $rm->photo ?? ($rm->image ?? ($rm->thumbnail ?? null));
            $urlP = $resolveRoomPhotoUrl($rawP);
            if ($urlP) {
                $bannerSlides[] = [
                    'url' => $urlP,
                    'title' => ($rm->name ?? ('Ruang ' . ($idxRoom + 1))),
                    'subtitle' => (($rm->location ?? 'Area Kantor') . ' • Kapasitas ' . ($rm->capacity ?? '-') . ' Orang'),
                ];
            }
        }
    @endphp

    <!-- Header Halaman -->
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Kelola Ruangan
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Tambah, ubah, dan atur status aktif atau maintenance ruang rapat
            </p>
        </div>

        @if (Route::has('rooms.create'))
            <a href="{{ route('rooms.create') }}"
               style="display:inline-flex;align-items:center;padding:10px 16px;border-radius:12px;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none;">
                + Tambah Ruangan
            </a>
        @endif
    </div>

    <!-- Notifikasi Status / Error -->
    @if (session('status'))
        <div style="margin-bottom:18px;border-radius:12px;border:1px solid #CBD5E1;background:#EEF4FA;padding:12px 16px;font-size:13px;font-weight:600;color:#0F3D6E;">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div style="margin-bottom:18px;border-radius:12px;border:1px solid #CBD5E1;background:#F1F5F9;padding:12px 16px;font-size:13px;font-weight:600;color:#0F172A;">
            {{ session('error') }}
        </div>
    @endif

    <!-- Banner Geser Galeri Foto Ruangan (Jika Ada Foto Banner) -->
    @if (count($bannerSlides) > 0)
        <div data-room-slider
             style="margin-bottom:22px;width:100%;height:300px;border-radius:18px;border:1px solid #E2E8F0;background:#E2E8F0;overflow:hidden;position:relative;user-select:none;box-shadow:0 4px 16px rgba(15,23,42,0.05);">
            <div data-slider-track
                 style="display:flex;height:100%;width:100%;transition:transform 0.35s ease;transform:translateX(0%);">
                @foreach ($bannerSlides as $bSlide)
                    <div style="min-width:100%;width:100%;height:100%;flex-shrink:0;position:relative;">
                        <img src="{{ $bSlide['url'] }}"
                             alt="{{ $bSlide['title'] }}"
                             draggable="false"
                             style="width:100%;height:100%;object-fit:cover;display:block;">
                        <div style="position:absolute;inset:auto 0 0 0;padding:18px 22px;background:linear-gradient(to top, rgba(15,23,42,0.78), rgba(15,23,42,0));color:#FFFFFF;">
                            <div style="font-size:16px;font-weight:700;">{{ $bSlide['title'] }}</div>
                            <div style="font-size:12px;color:#E2E8F0;margin-top:2px;">{{ $bSlide['subtitle'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (count($bannerSlides) > 1)
                <button type="button"
                        data-slide-prev
                        aria-label="Foto ruangan sebelumnya"
                        style="position:absolute;left:14px;top:50%;transform:translateY(-50%);width:36px;height:36px;border-radius:999px;border:none;background:rgba(15,23,42,0.62);color:#FFFFFF;font-size:20px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2;">
                    ‹
                </button>

                <button type="button"
                        data-slide-next
                        aria-label="Foto ruangan berikutnya"
                        style="position:absolute;right:14px;top:50%;transform:translateY(-50%);width:36px;height:36px;border-radius:999px;border:none;background:rgba(15,23,42,0.62);color:#FFFFFF;font-size:20px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2;">
                    ›
                </button>

                <div style="position:absolute;bottom:14px;right:20px;display:flex;align-items:center;gap:7px;background:rgba(15,23,42,0.45);padding:6px 10px;border-radius:999px;z-index:2;">
                    @foreach ($bannerSlides as $bIdx => $bSlide)
                        <button type="button"
                                data-slide-dot="{{ $bIdx }}"
                                aria-label="Slide {{ $bIdx + 1 }}"
                                style="width:8px;height:8px;border-radius:999px;border:none;padding:0;cursor:pointer;background:{{ $bIdx === 0 ? '#FFFFFF' : 'rgba(255,255,255,0.45)' }};">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Grid Kartu Daftar Ruangan -->
    @if (count($roomItems) === 0)
        <div style="background:#FFFFFF;border-radius:18px;border:1px solid #E2E8F0;padding:40px;text-align:center;font-size:13px;color:#64748B;">
            Belum ada data ruang rapat.
        </div>
    @else
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:20px;">
            @foreach ($roomItems as $room)
                @php
                    $isActive = (bool) ($room->is_active ?? true);
                    $rawPhotos = [];

                    $roomId = $room->id ?? null;
                    if ($roomId !== null && isset($customRoomPhotosById[$roomId]) && is_array($customRoomPhotosById[$roomId])) {
                        $rawPhotos = array_merge($rawPhotos, $customRoomPhotosById[$roomId]);
                    }

                    $roomNameKey = strtolower(trim((string) ($room->name ?? '')));
                    if ($roomNameKey !== '' && isset($customRoomPhotosByName[$roomNameKey]) && is_array($customRoomPhotosByName[$roomNameKey])) {
                        $rawPhotos = array_merge($rawPhotos, $customRoomPhotosByName[$roomNameKey]);
                    }

                    if (!empty($room->photos) && is_array($room->photos)) {
                        $rawPhotos = array_merge($rawPhotos, $room->photos);
                    } elseif (!empty($room->photos) && is_string($room->photos)) {
                        $decodedPhotos = json_decode($room->photos, true);
                        if (is_array($decodedPhotos)) {
                            $rawPhotos = array_merge($rawPhotos, $decodedPhotos);
                        }
                    }

                    $rawPhotos[] = $room->photo ?? ($room->image ?? ($room->thumbnail ?? null));

                    $roomSlides = collect($rawPhotos)
                        ->filter(function ($item) {
                            return !empty($item) && is_string($item);
                        })
                        ->map(function ($item) use ($resolveRoomPhotoUrl) {
                            return $resolveRoomPhotoUrl($item);
                        })
                        ->filter()
                        ->unique()
                        ->values();

                    $slideList = $roomSlides->all();
                    $slideTotal = count($slideList);
                @endphp

                <div style="background:#FFFFFF;border-radius:18px;border:1px solid #E2E8F0;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;box-shadow:0 2px 8px rgba(15,23,42,0.03);">
                    <div>
                        <!-- Slider Foto Ruangan di Bagian Atas Kartu -->
                        <div data-room-slider
                             style="width:100%;height:200px;background:#EEF4FA;border-bottom:1px solid #F1F5F9;overflow:hidden;position:relative;user-select:none;">
                            @if ($slideTotal > 0)
                                <div data-slider-track
                                     style="display:flex;height:100%;width:100%;transition:transform 0.3s ease;transform:translateX(0%);">
                                    @foreach ($slideList as $slideUrl)
                                        <div style="min-width:100%;width:100%;height:100%;flex-shrink:0;position:relative;">
                                            <img src="{{ $slideUrl }}"
                                                 alt="Foto {{ $room->name }}"
                                                 draggable="false"
                                                 data-room-img
                                                 style="width:100%;height:100%;object-fit:cover;display:block;">
                                            <div data-room-img-fallback
                                                 style="display:none;width:100%;height:100%;flex-direction:column;align-items:center;justify-content:center;color:#94A3B8;font-size:11px;padding:12px;text-align:center;">
                                                <span>Foto tidak dapat dimuat</span>
                                                <span style="font-size:10px;color:#CBD5E1;margin-top:4px;word-break:break-all;">{{ $slideUrl }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($slideTotal > 1)
                                    <button type="button"
                                            data-slide-prev
                                            aria-label="Geser foto ke kiri"
                                            style="position:absolute;left:10px;top:50%;transform:translateY(-50%);width:30px;height:30px;border-radius:999px;border:none;background:rgba(15,23,42,0.55);color:#FFFFFF;font-size:16px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2;">
                                        ‹
                                    </button>

                                    <button type="button"
                                            data-slide-next
                                            aria-label="Geser foto ke kanan"
                                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);width:30px;height:30px;border-radius:999px;border:none;background:rgba(15,23,42,0.55);color:#FFFFFF;font-size:16px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:2;">
                                        ›
                                    </button>

                                    <div style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);display:flex;align-items:center;gap:6px;background:rgba(15,23,42,0.38);padding:4px 8px;border-radius:999px;z-index:2;">
                                        @foreach ($slideList as $idx => $slideUrl)
                                            <button type="button"
                                                    data-slide-dot="{{ $idx }}"
                                                    aria-label="Slide {{ $idx + 1 }}"
                                                    style="width:7px;height:7px;border-radius:999px;border:none;padding:0;cursor:pointer;background:{{ $idx === 0 ? '#FFFFFF' : 'rgba(255,255,255,0.45)' }};">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <div style="width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#94A3B8;">
                                    <svg style="width:32px;height:32px;margin-bottom:6px;color:#CBD5E1;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    <span style="font-size:12px;font-weight:500;">No Photo</span>
                                </div>
                            @endif
                        </div>

                        <!-- Konten Informasi Ruangan -->
                        <div style="padding:16px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;">
                                <span style="display:inline-flex;align-items:center;padding:3px 10px;border-radius:8px;font-size:12px;font-weight:600;background:#EEF4FA;color:#0F3D6E;border:1px solid #CBD5E1;">
                                    {{ $room->capacity }} Orang
                                </span>

                                @if ($isActive)
                                    <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#0F3D6E;color:#FFFFFF;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;border:1px solid #CBD5E1;">
                                        Maintenance / Nonaktif
                                    </span>
                                @endif
                            </div>

                            <h3 style="margin:0;font-size:16px;font-weight:700;color:#0F172A;line-height:1.35;">
                                {{ $room->name }}
                            </h3>

                            <p style="margin:4px 0 0;font-size:12px;color:#64748B;">
                                {{ $room->location ?? 'Lokasi belum diatur' }}
                            </p>

                            <p style="margin:12px 0 0;padding-top:10px;border-top:1px solid #F1F5F9;font-size:12px;color:#475569;">
                                <strong style="color:#0F172A;">Fasilitas:</strong>
                                {{ $room->facilities ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Toggle Maintenance, Edit & Hapus -->
                    <div style="padding:0 16px 16px;display:flex;flex-direction:column;gap:8px;">
                        @if ($updateRouteName)
                            <form action="{{ route($updateRouteName, $room) }}" method="POST" style="margin:0;">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="toggle_active" value="1">
                                <input type="hidden" name="is_active" value="{{ $isActive ? 0 : 1 }}">
                                <button type="submit"
                                        style="width:100%;padding:7px 12px;border-radius:10px;border:1px solid #CBD5E1;background:{{ $isActive ? '#F8FAFC' : '#EEF4FA' }};color:#0F3D6E;font-size:12px;font-weight:600;cursor:pointer;">
                                    {{ $isActive ? 'Set Maintenance / Nonaktif' : 'Aktifkan Ruangan' }}
                                </button>
                            </form>
                        @endif

                        <div style="display:flex;align-items:center;gap:10px;">
                            @if (Route::has('rooms.edit'))
                                <a href="{{ route('rooms.edit', $room) }}"
                                   style="flex:1;text-align:center;padding:7px 12px;border-radius:10px;border:1px solid #0F3D6E;color:#0F3D6E;font-size:12px;font-weight:600;text-decoration:none;">
                                    Edit
                                </a>
                            @endif

                            @if (Route::has('rooms.destroy'))
                                <form action="{{ route('rooms.destroy', $room) }}"
                                      method="POST"
                                      class="delete-room-form"
                                      style="flex:1;margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            data-room-name="{{ $room->name }}"
                                            onclick="openDeleteModal(this)"
                                            style="width:100%;padding:7px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12px;font-weight:600;cursor:pointer;">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if (method_exists($rooms, 'hasPages') && $rooms->hasPages())
        <div style="margin-top:20px;background:#FFFFFF;border-radius:12px;border:1px solid #E2E8F0;padding:12px 16px;">
            {{ $rooms->links() }}
        </div>
    @endif

    <!-- Modal Konfirmasi Hapus Ruangan -->
    <div id="delete-room-modal"
         style="display:none;position:fixed;inset:0;z-index:50;align-items:center;justify-content:center;background:rgba(15,23,42,0.5);padding:16px;"
         role="dialog"
         aria-modal="true"
         aria-labelledby="delete-modal-title">
        <div style="width:100%;max-width:420px;border-radius:18px;background:#FFFFFF;border:1px solid #E2E8F0;box-shadow:0 20px 40px rgba(15,23,42,0.2);padding:22px;">
            <div style="display:flex;align-items:flex-start;gap:12px;">
                <div style="width:38px;height:38px;border-radius:12px;background:#EEF4FA;border:1px solid #CBD5E1;color:#0F3D6E;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <h3 id="delete-modal-title" style="margin:0;font-size:15px;font-weight:700;color:#0F172A;">
                        Konfirmasi Hapus Ruangan
                    </h3>
                    <p style="margin:4px 0 0;font-size:12px;color:#475569;line-height:1.5;">
                        Yakin ingin menghapus ruang rapat <span id="delete-room-name" style="font-weight:700;color:#0F172A;">ini</span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div style="margin-top:20px;display:flex;align-items:center;justify-content:flex-end;gap:10px;">
                <button type="button"
                        onclick="closeDeleteModal()"
                        style="padding:8px 14px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12px;font-weight:600;cursor:pointer;">
                    Batal
                </button>
                <button type="button"
                        id="confirm-delete-btn"
                        style="padding:8px 14px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:12px;font-weight:600;cursor:pointer;">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let pendingDeleteForm = null;

        function openDeleteModal(button) {
            pendingDeleteForm = button.closest('form');
            const roomName = button.getAttribute('data-room-name') || 'ini';
            const modal = document.getElementById('delete-room-modal');
            const nameEl = document.getElementById('delete-room-name');

            nameEl.textContent = '"' + roomName + '"';
            modal.style.display = 'flex';
        }

        function closeDeleteModal() {
            const modal = document.getElementById('delete-room-modal');
            modal.style.display = 'none';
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

        (function () {
            document.querySelectorAll('[data-room-img]').forEach(function (img) {
                img.addEventListener('error', function () {
                    img.style.display = 'none';
                    const fallback = img.nextElementSibling;
                    if (fallback && fallback.hasAttribute('data-room-img-fallback')) {
                        fallback.style.display = 'flex';
                    }
                });
            });

            document.querySelectorAll('[data-room-slider]').forEach(function (slider) {
                const track = slider.querySelector('[data-slider-track]');
                const slides = track ? Array.from(track.children) : [];
                if (!track || slides.length <= 1) return;

                const prevBtn = slider.querySelector('[data-slide-prev]');
                const nextBtn = slider.querySelector('[data-slide-next]');
                const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));
                let current = 0;
                let pointerStartX = null;

                function updateSlide(nextIndex) {
                    current = (nextIndex + slides.length) % slides.length;
                    track.style.transform = 'translateX(-' + (current * 100) + '%)';

                    dots.forEach(function (dot, idx) {
                        dot.style.background = idx === current ? '#FFFFFF' : 'rgba(255,255,255,0.45)';
                    });
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        updateSlide(current - 1);
                    });
                }

                if (nextBtn) {
                    nextBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        updateSlide(current + 1);
                    });
                }

                dots.forEach(function (dot) {
                    dot.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        updateSlide(Number(dot.getAttribute('data-slide-dot')));
                    });
                });

                slider.addEventListener('pointerdown', function (e) {
                    if (e.target.closest('button')) return;
                    pointerStartX = e.clientX;
                });

                slider.addEventListener('pointerup', function (e) {
                    if (pointerStartX === null) return;
                    const deltaX = e.clientX - pointerStartX;
                    pointerStartX = null;
                    if (Math.abs(deltaX) > 35) {
                        updateSlide(deltaX < 0 ? current + 1 : current - 1);
                    }
                });

                slider.addEventListener('pointercancel', function () {
                    pointerStartX = null;
                });
            });
        })();
    </script>
</x-app-layout>
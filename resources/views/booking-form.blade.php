@extends('layouts.public')

@section('title', 'Pesan Ruang Meeting - Formulir Booking')
@section('search_placeholder', 'Cari ruangan, lokasi, atau fasilitas...')

@section('content')
@php
    $chosenDate = old('booking_date', $selectedDate ?? now()->format('Y-m-d'));
    $chosenRoomId = old('room_id', $selectedRoomId ?? ($rooms->first()->id ?? null));
    $oldSlots = old('slots', $preselectedSlots ?? []);
    if (! is_array($oldSlots)) {
        $oldSlots = [];
    }

    $slotsPayload = $rooms->mapWithKeys(function ($room) {
        $booked = collect($room->bookings ?? [])->map(function ($b) {
            $start = \Carbon\Carbon::parse($b->start_time);
            $end = \Carbon\Carbon::parse($b->end_time);

            return [
                'start_minutes' => ($start->hour * 60) + $start->minute,
                'end_minutes' => ($end->hour * 60) + $end->minute,
                'label' => $start->format('H:i') . ' - ' . $end->format('H:i'),
                'requester_name' => $b->display_requester_name,
                'division_name' => $b->display_division_name,
                'title' => $b->title ?? ($b->purpose ?? 'Rapat'),
            ];
        })->values();

        return [$room->id => $booked];
    });

    $bookingResult = session('booking_result');
@endphp

<!-- Header Judul -->
<div class="mrb-page-head">
    <div>
        <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
            Pesan Ruang Meeting
        </h1>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
            Pilih ruang meeting, cek slot jam kosong pada tanggal terpilih, isi nama &amp; divisi, lalu ajukan pemesanan.
        </p>
    </div>

    <a href="{{ route('booking.schedule', ['date' => $chosenDate]) }}"
       style="display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
        Lihat Runtunan Jadwal
    </a>
</div>

@if ($errors->any())
    <div style="margin-bottom:18px;border-radius:12px;border:1px solid #FECDD3;background:#FFF1F2;padding:12px 16px;font-size:13px;color:#9F1239;">
        <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Grid Utama: Kartu Ruangan (Kiri) + Formulir Booking (Kanan) -->
<div class="mrb-main-grid">
    <!-- Kiri: Katalog Ruangan -->
    <div class="mrb-rooms-grid" id="roomsGrid">
        @forelse ($rooms as $room)
            @php
                $rawPhotos = $room->photos ?? [];
                if (is_string($rawPhotos)) {
                    $decoded = json_decode($rawPhotos, true);
                    $rawPhotos = is_array($decoded) ? $decoded : ($rawPhotos ? [$rawPhotos] : []);
                }
                if (empty($rawPhotos) && !empty($room->photo)) {
                    $rawPhotos = [$room->photo];
                }
                $photoUrls = collect($rawPhotos)->filter()->map(function ($p) {
                    return \Illuminate\Support\Str::startsWith($p, ['http://', 'https://'])
                        ? $p
                        : asset('storage/' . ltrim($p, '/'));
                })->values();
                $isSelected = (string) $chosenRoomId === (string) $room->id;
                $searchKeywords = strtolower(trim(($room->name ?? '') . ' ' . ($room->location ?? '') . ' ' . ($room->facilities ?? '')));
            @endphp

            <div data-room-card="{{ $room->id }}"
                 data-search-text="{{ $searchKeywords }}"
                 class="mrb-card"
                 style="border:1.5px solid {{ $isSelected ? '#0F3D6E' : '#E2E8F0' }};overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;">
                <div>
                    <div style="position:relative;height:152px;background:#EEF4FA;overflow:hidden;">
                        @if ($photoUrls->isNotEmpty())
                            <img id="room-img-{{ $room->id }}"
                                 src="{{ $photoUrls->first() }}"
                                 alt="{{ $room->name }}"
                                 style="width:100%;height:100%;object-fit:cover;display:block;">
                            @if ($photoUrls->count() > 1)
                                <div style="position:absolute;bottom:8px;right:8px;display:flex;gap:6px;">
                                    <button type="button"
                                            onclick="cycleRoomPhoto({{ $room->id }}, -1)"
                                            style="width:26px;height:26px;border-radius:8px;border:1px solid #E2E8F0;background:rgba(255,255,255,0.92);color:#0F3D6E;font-weight:700;cursor:pointer;">
                                        ‹
                                    </button>
                                    <button type="button"
                                            onclick="cycleRoomPhoto({{ $room->id }}, 1)"
                                            style="width:26px;height:26px;border-radius:8px;border:1px solid #E2E8F0;background:rgba(255,255,255,0.92);color:#0F3D6E;font-weight:700;cursor:pointer;">
                                        ›
                                    </button>
                                </div>
                                <span id="room-photo-counter-{{ $room->id }}"
                                      style="position:absolute;bottom:8px;left:8px;padding:2px 8px;border-radius:999px;background:rgba(15,61,110,0.85);color:#FFFFFF;font-size:10.5px;font-weight:600;">
                                    1 / {{ $photoUrls->count() }} Foto
                                </span>
                            @endif
                        @else
                            <div style="height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#64748B;font-size:12px;gap:4px;">
                                <svg style="width:28px;height:28px;color:#94A3B8;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18" />
                                </svg>
                                <span>Belum ada foto ruangan</span>
                            </div>
                        @endif
                    </div>

                    <div style="padding:14px 16px;">
                        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                            <div>
                                <div style="font-size:15px;font-weight:700;color:#0F172A;">{{ $room->name }}</div>
                                <div style="font-size:12px;color:#64748B;">{{ $room->location ?? 'Lokasi belum diatur' }}</div>
                            </div>
                            <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;white-space:nowrap;">
                                {{ $room->capacity }} Orang
                            </span>
                        </div>

                        <p style="margin:10px 0 0;font-size:12px;color:#475569;">
                            Fasilitas: {{ $room->facilities ?? '-' }}
                        </p>

                        <div style="margin-top:10px;padding-top:10px;border-top:1px solid #F1F5F9;">
                            <div style="font-size:11px;font-weight:600;color:#475569;margin-bottom:4px;">
                                Terpakai ({{ \Carbon\Carbon::parse($chosenDate)->format('d/m/Y') }}):
                            </div>
                            @forelse ($room->bookings ?? [] as $bItem)
                                <div style="font-size:11px;color:#9F1239;background:#FFF1F2;border-radius:7px;padding:4px 8px;margin-top:4px;display:flex;justify-content:space-between;gap:6px;">
                                    <span style="font-weight:700;white-space:nowrap;">
                                        {{ \Carbon\Carbon::parse($bItem->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($bItem->end_time)->format('H:i') }}
                                    </span>
                                    <span style="color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $bItem->display_requester_name }} ({{ $bItem->display_division_name }})
                                    </span>
                                </div>
                            @empty
                                <div style="font-size:11px;color:#047857;font-weight:500;">Kosong sepanjang hari</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div style="padding:0 16px 16px;">
                    <button type="button"
                            onclick="selectRoomInForm({{ $room->id }})"
                            style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #0F3D6E;background:{{ $isSelected ? '#0F3D6E' : '#FFFFFF' }};color:{{ $isSelected ? '#FFFFFF' : '#0F3D6E' }};font-size:12.5px;font-weight:600;cursor:pointer;font-family:inherit;">
                        {{ $isSelected ? 'Ruangan Dipilih' : 'Pilih & Cek Slot' }}
                    </button>
                </div>
            </div>

            @if ($photoUrls->count() > 1)
                <script>
                    window.roomPhotosMap = window.roomPhotosMap || {};
                    window.roomPhotosMap[{{ $room->id }}] = {
                        index: 0,
                        urls: @json($photoUrls)
                    };
                </script>
            @endif
        @empty
            <div style="grid-column:1/-1;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:28px;text-align:center;color:#64748B;font-size:13px;">
                Belum ada ruang meeting aktif yang dibuat oleh admin.
            </div>
        @endforelse
    </div>

    <!-- Kanan: Formulir Detail Pemesanan & Slot Jam -->
    <div class="mrb-form-card" id="bookingFormCard">
        <h2 style="margin:0 0 14px;font-size:16px;font-weight:700;color:#0F172A;">
            Detail Pemesanan &amp; Slot Jam
        </h2>

        <form id="publicBookingForm" method="POST" action="{{ route('booking.submit') }}" style="display:flex;flex-direction:column;gap:13px;">
            @csrf

            <div>
                <label for="requester_name" class="mrb-label">
                    Nama Pemesan <span style="color:#E11D48;">*</span>
                </label>
                <input id="requester_name" type="text" name="requester_name" value="{{ old('requester_name') }}" required
                       placeholder="Masukkan nama lengkap Anda"
                       class="mrb-input">
            </div>

            <div>
                <label for="division_id" class="mrb-label">
                    Divisi <span style="color:#E11D48;">*</span>
                </label>
                <select id="division_id" name="division_id" required class="mrb-input">
                    <option value="">-- Pilih Divisi --</option>
                    @foreach ($divisions as $division)
                        <option value="{{ $division->id }}" {{ (string) old('division_id') === (string) $division->id ? 'selected' : '' }}>
                            {{ $division->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="room_id" class="mrb-label">
                    Ruang Meeting <span style="color:#E11D48;">*</span>
                </label>
                <select id="room_id" name="room_id" required onchange="onRoomChange()" class="mrb-input">
                    @foreach ($rooms as $room)
                        <option value="{{ $room->id }}" {{ (string) $chosenRoomId === (string) $room->id ? 'selected' : '' }}>
                            {{ $room->name }} ({{ $room->capacity }} Orang)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="booking_date" class="mrb-label">
                    Tanggal Meeting <span style="color:#E11D48;">*</span>
                </label>
                <input id="booking_date" type="date" name="booking_date" value="{{ $chosenDate }}" required
                       onchange="reloadSlotsForDate(this.value)"
                       class="mrb-input">
            </div>

            <!-- Panel Slot Jam yang Sudah Disediakan -->
            <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;">
                    <span style="font-size:12px;font-weight:700;color:#0F3D6E;">
                        Slot Jam (08:00 - 17:00) <span style="color:#E11D48;">*</span>
                    </span>
                    <span style="font-size:10.5px;color:#64748B;">
                        Klik slot kosong untuk isi jam
                    </span>
                </div>

                <div id="slotGrid" class="mrb-slot-grid"></div>
                <div id="selectedSlotsInputs"></div>

                <div id="selectedSlotSummary" style="margin-top:8px;padding:7px 10px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;font-size:11.5px;color:#475569;">
                    Belum ada jam dipilih.
                </div>

                <div style="display:flex;align-items:center;gap:12px;margin-top:8px;font-size:10.5px;color:#475569;">
                    <span style="display:inline-flex;align-items:center;gap:4px;">
                        <span style="width:8px;height:8px;border-radius:999px;background:#0F3D6E;display:inline-block;"></span>
                        Kosong (bisa dipilih)
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:4px;">
                        <span style="width:8px;height:8px;border-radius:999px;background:#CBD5E1;display:inline-block;"></span>
                        Terpakai (diblokir)
                    </span>
                </div>
            </div>

            <div>
                <label for="purpose" class="mrb-label">
                    Keperluan / Agenda Meeting
                </label>
                <input id="purpose" type="text" name="purpose" value="{{ old('purpose') }}"
                       placeholder="Contoh: Rapat koordinasi proyek mingguan"
                       class="mrb-input">
            </div>

            <button id="submitBookingBtn"
                    type="submit"
                    style="margin-top:4px;width:100%;padding:11px 16px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;">
                Ajukan Booking Ruangan
            </button>
        </form>
    </div>
</div>

<!-- POP-UP MODAL NOTIFIKASI HASIL BOOKING -->
@if (!empty($bookingResult))
    <div id="bookingResultModal" class="mrb-modal-backdrop" role="dialog" aria-modal="true">
        <div class="mrb-modal-card">
            @if (($bookingResult['type'] ?? '') === 'approved')
                <div style="background:#0F3D6E;padding:18px 22px;color:#FFFFFF;display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:10px;background:#10B981;color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6EE7B7;">
                            Booking Diterima Otomatis
                        </div>
                        <h3 style="margin:2px 0 0;font-size:17px;font-weight:700;">
                            Ruang Rapat Berhasil Dibooking!
                        </h3>
                    </div>
                </div>

                <div style="padding:20px 22px;display:flex;flex-direction:column;gap:14px;">
                    <div style="border-radius:12px;border:2px solid #F59E0B;background:#FFFBEB;padding:12px 14px;font-size:12px;color:#78350F;line-height:1.5;">
                        <strong>SILAKAN SCREENSHOT POP-UP INI!</strong><br>
                        Simpan tangkapan layar bukti booking berikut sebagai bukti resmi pemakaian ruang rapat Anda.
                    </div>

                    <div style="border-radius:12px;border:1px solid #E2E8F0;background:#F8FAFC;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:8px;border-bottom:1px solid #E2E8F0;">
                            <span style="color:#64748B;font-weight:600;">Kode Booking</span>
                            <span style="padding:3px 10px;border-radius:8px;background:#0F3D6E;color:#FFFFFF;font-weight:700;">{{ $bookingResult['booking_code'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Nama Pemesan</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['requester_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Divisi</span>
                            <strong style="color:#0F3D6E;text-align:right;">{{ $bookingResult['division_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Ruangan</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['room_name'] }} ({{ $bookingResult['room_location'] }})</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Tanggal</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['date_formatted'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Jam Pemakaian</span>
                            <strong style="color:#047857;text-align:right;">{{ $bookingResult['time_range'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Keperluan</span>
                            <span style="color:#334155;text-align:right;">{{ $bookingResult['purpose'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;padding-top:6px;border-top:1px solid #E2E8F0;font-size:11px;color:#64748B;">
                            <span>Waktu Diterima</span>
                            <span>{{ $bookingResult['submitted_at'] }}</span>
                        </div>
                    </div>

                    <div class="no-print" style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" onclick="window.print()"
                                style="padding:9px 14px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;">
                            Cetak Bukti
                        </button>
                        <button type="button" onclick="closeBookingModal()"
                                style="padding:9px 16px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;">
                            Sudah Saya Screenshot (Tutup)
                        </button>
                    </div>
                </div>
            @else
                <div style="background:#BE123C;padding:18px 22px;color:#FFFFFF;display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.2);color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#FFE4E6;">
                            Booking Ditolak Otomatis
                        </div>
                        <h3 style="margin:2px 0 0;font-size:17px;font-weight:700;">
                            Maaf, Ruangan Sudah Terisi!
                        </h3>
                    </div>
                </div>

                <div style="padding:20px 22px;display:flex;flex-direction:column;gap:14px;">
                    <p style="margin:0;font-size:13px;color:#334155;line-height:1.5;">
                        {{ $bookingResult['message'] }}
                    </p>

                    <div style="border-radius:12px;border:1px solid #FECDD3;background:#FFF1F2;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9F1239;padding-bottom:6px;border-bottom:1px solid #FECDD3;">
                            Sedang Dipakai Oleh:
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Nama Pemakai</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['holder_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Divisi</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['holder_division'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Ruangan &amp; Jam</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['room_name'] }} • {{ $bookingResult['holder_time'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Keperluan</span>
                            <span style="color:#334155;">{{ $bookingResult['holder_purpose'] }}</span>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end;">
                        <button type="button" onclick="closeBookingModal()"
                                style="padding:9px 16px;border-radius:10px;border:none;background:#BE123C;color:#FFFFFF;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;">
                            Pilih Jam / Ruangan Lain
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    window.roomBookedSlots = @json($slotsPayload);
    window.predefinedSlots = @json($timeSlots);
    window.selectedSlots = @json($oldSlots);

    window.onPublicSearch = function (keyword) {
        const q = String(keyword || '').toLowerCase().trim();
        document.querySelectorAll('[data-room-card]').forEach(function (card) {
            const text = card.getAttribute('data-search-text') || '';
            card.style.display = (!q || text.indexOf(q) !== -1) ? 'flex' : 'none';
        });
    };

    function timeToMinutes(hhmm) {
        const parts = String(hhmm).split(':');
        return (parseInt(parts[0], 10) * 60) + parseInt(parts[1], 10);
    }

    function getBookedInfoForSlot(roomId, slotStart, slotEnd) {
        const bookedList = (window.roomBookedSlots && window.roomBookedSlots[String(roomId)]) || [];
        const sMin = timeToMinutes(slotStart);
        const eMin = timeToMinutes(slotEnd);

        return bookedList.find(function (b) {
            return sMin < b.end_minutes && eMin > b.start_minutes;
        }) || null;
    }

    function isSlotTaken(roomId, slotStart, slotEnd) {
        return getBookedInfoForSlot(roomId, slotStart, slotEnd) !== null;
    }

    function syncHiddenSlotInputs() {
        const inputsWrap = document.getElementById('selectedSlotsInputs');
        const summaryEl = document.getElementById('selectedSlotSummary');
        if (!inputsWrap || !summaryEl) return;

        inputsWrap.innerHTML = '';
        window.selectedSlots.sort();

        window.selectedSlots.forEach(function (s) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'slots[]';
            input.value = s;
            inputsWrap.appendChild(input);
        });

        if (window.selectedSlots.length === 0) {
            summaryEl.innerHTML = 'Belum ada jam dipilih. Klik slot kosong di atas.';
            summaryEl.style.background = '#FFFFFF';
            summaryEl.style.borderColor = '#E2E8F0';
            summaryEl.style.color = '#475569';
        } else {
            const firstStart = window.selectedSlots[0];
            const lastStart = window.selectedSlots[window.selectedSlots.length - 1];
            const lastEnd = window.predefinedSlots[lastStart];
            summaryEl.innerHTML = 'Jam dipilih: <strong style="color:#0F3D6E;">' + firstStart + ' - ' + lastEnd + ' WIB</strong> (' + window.selectedSlots.length + ' jam)';
            summaryEl.style.background = '#EEF4FA';
            summaryEl.style.borderColor = '#CBD5E1';
            summaryEl.style.color = '#0F172A';
        }
    }

    function toggleSlotSelection(roomId, slotStart) {
        const slotKeys = Object.keys(window.predefinedSlots);
        const clickedIndex = slotKeys.indexOf(slotStart);
        if (clickedIndex === -1) return;

        if (window.selectedSlots.length === 0) {
            window.selectedSlots = [slotStart];
        } else if (window.selectedSlots.includes(slotStart)) {
            if (window.selectedSlots.length === 1) {
                window.selectedSlots = [];
            } else if (slotStart === window.selectedSlots[0]) {
                window.selectedSlots.shift();
            } else if (slotStart === window.selectedSlots[window.selectedSlots.length - 1]) {
                window.selectedSlots.pop();
            } else {
                window.selectedSlots = [slotStart];
            }
        } else {
            const firstIdx = slotKeys.indexOf(window.selectedSlots[0]);
            const lastIdx = slotKeys.indexOf(window.selectedSlots[window.selectedSlots.length - 1]);

            if (clickedIndex === lastIdx + 1 || clickedIndex === firstIdx - 1) {
                window.selectedSlots.push(slotStart);
                window.selectedSlots.sort();
            } else if (clickedIndex > lastIdx) {
                let allFree = true;
                for (let i = firstIdx; i <= clickedIndex; i++) {
                    const k = slotKeys[i];
                    if (isSlotTaken(roomId, k, window.predefinedSlots[k])) {
                        allFree = false;
                        break;
                    }
                }
                if (allFree) {
                    window.selectedSlots = slotKeys.slice(firstIdx, clickedIndex + 1);
                } else {
                    window.selectedSlots = [slotStart];
                }
            } else {
                window.selectedSlots = [slotStart];
            }
        }

        renderTimeSlots(roomId);
    }

    function renderTimeSlots(roomId) {
        const container = document.getElementById('slotGrid');
        if (!container) return;

        window.selectedSlots = window.selectedSlots.filter(function (s) {
            const e = window.predefinedSlots[s];
            return e && !isSlotTaken(roomId, s, e);
        });

        container.innerHTML = '';

        Object.entries(window.predefinedSlots).forEach(function ([startStr, endStr]) {
            const takenInfo = getBookedInfoForSlot(roomId, startStr, endStr);
            const isTaken = takenInfo !== null;
            const isSelected = window.selectedSlots.includes(startStr);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.disabled = isTaken;
            btn.className = 'slot-btn ' + (isTaken ? 'is-taken' : (isSelected ? 'is-selected' : 'is-available'));

            const timeSpan = document.createElement('span');
            timeSpan.textContent = startStr + '-' + endStr;
            btn.appendChild(timeSpan);

            const subSpan = document.createElement('span');
            subSpan.className = 'slot-sub';
            if (isTaken) {
                subSpan.textContent = takenInfo.requester_name;
                subSpan.style.color = '#BE123C';
                btn.title = 'Diblokir — Dipakai oleh ' + takenInfo.requester_name + ' (' + takenInfo.division_name + ')';
            } else {
                subSpan.textContent = isSelected ? 'Dipilih' : 'Kosong';
                subSpan.style.color = isSelected ? '#CBD5E1' : '#64748B';
                btn.title = 'Klik untuk memilih slot ' + startStr + ' - ' + endStr;
                btn.addEventListener('click', function () {
                    toggleSlotSelection(roomId, startStr);
                });
            }
            btn.appendChild(subSpan);

            container.appendChild(btn);
        });

        syncHiddenSlotInputs();
    }

    function cycleRoomPhoto(roomId, step) {
        const entry = window.roomPhotosMap && window.roomPhotosMap[roomId];
        if (!entry || !entry.urls || !entry.urls.length) return;
        entry.index = (entry.index + step + entry.urls.length) % entry.urls.length;
        const img = document.getElementById('room-img-' + roomId);
        const counter = document.getElementById('room-photo-counter-' + roomId);
        if (img) img.src = entry.urls[entry.index];
        if (counter) counter.textContent = (entry.index + 1) + ' / ' + entry.urls.length + ' Foto';
    }

    function highlightSelectedRoom(roomId) {
        document.querySelectorAll('[data-room-card]').forEach(function (card) {
            const isMatch = String(card.getAttribute('data-room-card')) === String(roomId);
            card.style.borderColor = isMatch ? '#0F3D6E' : '#E2E8F0';
            const btn = card.querySelector('button[onclick^="selectRoomInForm"]');
            if (btn) {
                btn.style.background = isMatch ? '#0F3D6E' : '#FFFFFF';
                btn.style.color = isMatch ? '#FFFFFF' : '#0F3D6E';
                btn.textContent = isMatch ? 'Ruangan Dipilih' : 'Pilih & Cek Slot';
            }
        });
        renderTimeSlots(roomId);
    }

    function selectRoomInForm(roomId) {
        const select = document.getElementById('room_id');
        if (select) {
            select.value = String(roomId);
        }
        window.selectedSlots = [];
        highlightSelectedRoom(roomId);
    }

    function onRoomChange() {
        const select = document.getElementById('room_id');
        if (select) {
            window.selectedSlots = [];
            highlightSelectedRoom(select.value);
        }
    }

    function reloadSlotsForDate(dateVal) {
        const select = document.getElementById('room_id');
        const roomId = select ? select.value : '';
        const url = new URL(window.location.href);
        if (dateVal) url.searchParams.set('date', dateVal);
        if (roomId) url.searchParams.set('room_id', roomId);
        url.searchParams.delete('slot');
        window.location.href = url.toString();
    }

    function closeBookingModal() {
        const modal = document.getElementById('bookingResultModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('room_id');
        if (select && select.value) {
            renderTimeSlots(select.value);
        }

        const form = document.getElementById('publicBookingForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (window.selectedSlots.length === 0) {
                    e.preventDefault();
                    alert('Silakan pilih minimal 1 slot jam yang tersedia terlebih dahulu.');
                    return false;
                }
                const submitBtn = document.getElementById('submitBookingBtn');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memproses Booking...';
                }
            });
        }
    });
</script>
@endpush

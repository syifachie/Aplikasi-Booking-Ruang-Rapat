<x-app-layout>
    @php
        $chosenDate = old('booking_date', $selectedDate ?? now()->format('Y-m-d'));
        $chosenRoomId = old('room_id', $selectedRoomId ?? ($rooms->first()->id ?? null));

        $slotsPayload = $rooms->mapWithKeys(function ($room) {
            $booked = collect($room->bookings ?? [])->map(function ($b) {
                $start = \Carbon\Carbon::parse($b->start_time);
                $end = \Carbon\Carbon::parse($b->end_time);

                return [
                    'start_minutes' => ($start->hour * 60) + $start->minute,
                    'end_minutes' => ($end->hour * 60) + $end->minute,
                    'label' => $start->format('H:i').' - '.$end->format('H:i'),
                    'title' => $b->title ?? ($b->purpose ?? 'Rapat'),
                    'status' => $b->status ?? 'pending',
                ];
            })->values();

            return [$room->id => $booked];
        });
    @endphp

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Pesan Ruang Meeting
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Pilih ruang meeting, cek slot jam kosong pada tanggal terpilih, lalu ajukan jadwal pemesanan.
            </p>
        </div>

        <a href="{{ route('bookings.index') }}"
           style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
            Booking Saya
        </a>
    </div>

    @if ($errors->any())
        <div style="margin-bottom:18px;border-radius:12px;border:1px solid #CBD5E1;background:#F1F5F9;padding:12px 16px;font-size:13px;color:#0F172A;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="display:grid;grid-template-columns:minmax(0, 1.35fr) minmax(0, 1fr);gap:20px;align-items:start;">
        <!-- Katalog Ruangan Buatan Admin + Foto -->
        <div style="display:grid;grid-template-columns:repeat(auto-fill, minmax(260px, 1fr));gap:16px;">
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
                @endphp

                <div data-room-card="{{ $room->id }}"
                     style="background:#FFFFFF;border:1px solid {{ $isSelected ? '#0F3D6E' : '#E2E8F0' }};border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,0.04);display:flex;flex-direction:column;justify-content:space-between;">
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
                                <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#64748B;font-size:12px;">
                                    Belum ada foto ruangan
                                </div>
                            @endif
                        </div>

                        <div style="padding:14px 16px;">
                            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                                <div>
                                    <div style="font-size:15px;font-weight:700;color:#0F172A;">{{ $room->name }}</div>
                                    <div style="font-size:12px;color:#64748B;">{{ $room->location ?? 'Lokasi belum diatur' }}</div>
                                </div>
                                <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;">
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
                                    <div style="font-size:11px;color:#0F3D6E;background:#EEF4FA;border-radius:7px;padding:4px 8px;margin-top:4px;display:flex;justify-content:space-between;gap:6px;">
                                        <span style="font-weight:600;">
                                            {{ \Carbon\Carbon::parse($bItem->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($bItem->end_time)->format('H:i') }}
                                        </span>
                                        <span style="color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                            {{ $bItem->title ?? ($bItem->purpose ?? 'Rapat') }}
                                        </span>
                                    </div>
                                @empty
                                    <div style="font-size:11px;color:#64748B;">Kosong sepanjang hari</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div style="padding:0 16px 16px;">
                        <button type="button"
                                onclick="selectRoomInForm({{ $room->id }})"
                                style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #0F3D6E;background:{{ $isSelected ? '#0F3D6E' : '#FFFFFF' }};color:{{ $isSelected ? '#FFFFFF' : '#0F3D6E' }};font-size:12.5px;font-weight:600;cursor:pointer;">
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

        <!-- Form Pengajuan Booking + Cek Slot Jam Kosong -->
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:20px;box-shadow:0 1px 3px rgba(15,23,42,0.04);position:sticky;top:88px;">
            <h2 style="margin:0 0 14px;font-size:16px;font-weight:700;color:#0F172A;">
                Detail Pemesanan & Slot Jam
            </h2>

            <form method="POST" action="{{ route('bookings.store') }}" style="display:flex;flex-direction:column;gap:14px;">
                @csrf

                <div>
                    <label for="room_id" style="display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;">
                        Ruang Meeting
                    </label>
                    <select id="room_id" name="room_id" required
                            onchange="onRoomOrDateChange()"
                            style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" {{ (string) $chosenRoomId === (string) $room->id ? 'selected' : '' }}>
                                {{ $room->name }} ({{ $room->capacity }} Orang)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="booking_date" style="display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;">
                        Tanggal Meeting
                    </label>
                    <input id="booking_date" type="date" name="booking_date" value="{{ $chosenDate }}" required
                           onchange="reloadSlotsForDate(this.value)"
                           style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
                </div>

                <!-- Panel Cek Slot Jam Kosong -->
                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;">
                        <span style="font-size:12px;font-weight:700;color:#0F3D6E;">
                            Slot Jam (08:00 - 17:00)
                        </span>
                        <span style="font-size:11px;color:#64748B;">
                            Klik slot kosong untuk isi jam
                        </span>
                    </div>

                    <div id="slotGrid" style="display:grid;grid-template-columns:repeat(3, minmax(0, 1fr));gap:6px;"></div>

                    <div style="display:flex;align-items:center;gap:12px;margin-top:8px;font-size:10.5px;color:#475569;">
                        <span style="display:inline-flex;align-items:center;gap:4px;">
                            <span style="width:8px;height:8px;border-radius:999px;background:#0F3D6E;display:inline-block;"></span>
                            Kosong (bisa dipilih)
                        </span>
                        <span style="display:inline-flex;align-items:center;gap:4px;">
                            <span style="width:8px;height:8px;border-radius:999px;background:#CBD5E1;display:inline-block;"></span>
                            Terpakai
                        </span>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label for="start_time" style="display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;">
                            Jam Mulai
                        </label>
                        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', '09:00') }}" required
                               style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
                    </div>

                    <div>
                        <label for="end_time" style="display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;">
                            Jam Selesai
                        </label>
                        <input id="end_time" type="time" name="end_time" value="{{ old('end_time', '10:00') }}" required
                               style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
                    </div>
                </div>

                <div>
                    <label for="purpose" style="display:block;font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;">
                        Keperluan / Agenda Meeting
                    </label>
                    <input id="purpose" type="text" name="purpose" value="{{ old('purpose') }}"
                           placeholder="Contoh: Rapat koordinasi proyek mingguan"
                           style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
                </div>

                <button type="submit"
                        style="margin-top:4px;width:100%;padding:11px 16px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;cursor:pointer;">
                    Ajukan Booking Ruangan
                </button>
            </form>
        </div>
    </div>

    <script>
        window.roomBookedSlots = @json($slotsPayload);

        function pad2(n) {
            return String(n).padStart(2, '0');
        }

        function renderTimeSlots(roomId) {
            const container = document.getElementById('slotGrid');
            if (!container) return;

            const bookedList = (window.roomBookedSlots && window.roomBookedSlots[String(roomId)]) || [];
            container.innerHTML = '';

            for (let hour = 8; hour < 17; hour++) {
                const startMin = hour * 60;
                const endMin = (hour + 1) * 60;
                const startStr = pad2(hour) + ':00';
                const endStr = pad2(hour + 1) + ':00';

                const isTaken = bookedList.some(function (b) {
                    return startMin < b.end_minutes && endMin > b.start_minutes;
                });

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.disabled = isTaken;
                btn.textContent = startStr + '-' + endStr;
                btn.style.padding = '7px 6px';
                btn.style.borderRadius = '8px';
                btn.style.fontSize = '11px';
                btn.style.fontWeight = '600';
                btn.style.textAlign = 'center';

                if (isTaken) {
                    btn.style.border = '1px solid #E2E8F0';
                    btn.style.background = '#E2E8F0';
                    btn.style.color = '#64748B';
                    btn.style.cursor = 'not-allowed';
                    btn.title = 'Slot jam sudah terpakai';
                } else {
                    btn.style.border = '1px solid #0F3D6E';
                    btn.style.background = '#FFFFFF';
                    btn.style.color = '#0F3D6E';
                    btn.style.cursor = 'pointer';
                    btn.title = 'Klik untuk memilih slot ' + startStr + ' - ' + endStr;
                    btn.addEventListener('click', function () {
                        const startInput = document.getElementById('start_time');
                        const endInput = document.getElementById('end_time');
                        if (startInput) startInput.value = startStr;
                        if (endInput) endInput.value = endStr;

                        container.querySelectorAll('button:not(:disabled)').forEach(function (b) {
                            b.style.background = '#FFFFFF';
                            b.style.color = '#0F3D6E';
                        });
                        btn.style.background = '#0F3D6E';
                        btn.style.color = '#FFFFFF';
                    });
                }

                container.appendChild(btn);
            }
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
            highlightSelectedRoom(roomId);
        }

        function onRoomOrDateChange() {
            const select = document.getElementById('room_id');
            if (select) {
                highlightSelectedRoom(select.value);
            }
        }

        function reloadSlotsForDate(dateVal) {
            const select = document.getElementById('room_id');
            const roomId = select ? select.value : '';
            const url = new URL(window.location.href);
            if (dateVal) url.searchParams.set('date', dateVal);
            if (roomId) url.searchParams.set('room_id', roomId);
            window.location.href = url.toString();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('room_id');
            if (select && select.value) {
                renderTimeSlots(select.value);
            }
        });
    </script>
</x-app-layout>
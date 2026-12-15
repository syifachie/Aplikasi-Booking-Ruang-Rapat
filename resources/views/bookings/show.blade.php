<x-app-layout>
    @php
        $room = $booking->room;
        $st = $booking->status ?? 'pending';
        $stLabel = match($st) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => 'Menunggu',
        };

        $dateText = !empty($booking->booking_date)
            ? \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y')
            : ($booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->translatedFormat('l, d F Y') : '-');

        $startTimeText = $booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->format('H:i') : '-';
        $endTimeText = $booking->end_time ? \Carbon\Carbon::parse($booking->end_time)->format('H:i') : '-';

        $approvedNote = $booking->admin_note ?? ($booking->notes ?? null);

        $rawPhotos = $room->photos ?? [];
        if (is_string($rawPhotos)) {
            $decoded = json_decode($rawPhotos, true);
            $rawPhotos = is_array($decoded) ? $decoded : ($rawPhotos ? [$rawPhotos] : []);
        }
        if (empty($rawPhotos) && !empty($room->photo ?? null)) {
            $rawPhotos = [$room->photo];
        }
        $photoUrls = collect($rawPhotos)->filter()->map(function ($p) {
            return \Illuminate\Support\Str::startsWith($p, ['http://', 'https://'])
                ? $p
                : asset('storage/' . ltrim($p, '/'));
        })->values();

        $rawFacilities = $room->facilities ?? null;
        if (is_array($rawFacilities)) {
            $facilitiesText = !empty($rawFacilities) ? implode(', ', $rawFacilities) : '-';
        } elseif (is_string($rawFacilities)) {
            $decodedFacilities = json_decode($rawFacilities, true);
            $facilitiesText = is_array($decodedFacilities)
                ? (!empty($decodedFacilities) ? implode(', ', $decodedFacilities) : '-')
                : ($rawFacilities !== '' ? $rawFacilities : '-');
        } else {
            $facilitiesText = '-';
        }
    @endphp

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Detail Jadwal Meeting
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Ringkasan lengkap informasi ruangan, jadwal peminjaman, status, dan catatan admin.
            </p>
        </div>

        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            @if (($isAdmin ?? false) && Route::has('admin.bookings.history'))
                <a href="{{ route('admin.bookings.history') }}"
                   style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
                    Kembali ke Riwayat Booking
                </a>
            @elseif (Route::has('bookings.index'))
                <a href="{{ route('bookings.index') }}"
                   style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
                    Kembali ke Booking Saya
                </a>
            @endif
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:20px;align-items:start;">
        <!-- Kolom Kiri: Ringkasan Jadwal & Catatan Admin -->
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:20px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding-bottom:16px;border-bottom:1px solid #F1F5F9;">
                <div>
                    <div style="font-size:11.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;">
                        Agenda / Keperluan Meeting
                    </div>
                    <h2 style="margin:4px 0 0;font-size:18px;font-weight:700;color:#0F172A;">
                        {{ $booking->title ?? 'Rapat Ruang Meeting' }}
                    </h2>
                </div>

                <span style="padding:4px 12px;border-radius:999px;font-size:11.5px;font-weight:600;white-space:nowrap;background:{{ $st === 'approved' ? '#0F3D6E' : '#EEF4FA' }};color:{{ $st === 'approved' ? '#FFFFFF' : '#0F3D6E' }};">
                    {{ $stLabel }}
                </span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));gap:14px;margin-top:16px;">
                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Tanggal Meeting</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $dateText }}</div>
                </div>

                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Waktu Pelaksanaan</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $startTimeText }} - {{ $endTimeText }} WIB</div>
                </div>

                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Peminjam</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $booking->user->name ?? '-' }}</div>
                </div>
            </div>

            <!-- Catatan / Alasan Admin -->
            <div style="margin-top:18px;padding:14px 16px;border-radius:12px;border:1px solid #CBD5E1;background:#EEF4FA;">
                <div style="font-size:12px;font-weight:700;color:#0F3D6E;margin-bottom:4px;">
                    Catatan / Alasan Admin
                </div>
                @if ($st === 'rejected' && !empty($booking->rejection_reason))
                    <p style="margin:0;font-size:13px;color:#0F172A;">
                        Alasan penolakan: {{ $booking->rejection_reason }}
                    </p>
                @elseif ($st === 'approved' && !empty($approvedNote))
                    <p style="margin:0;font-size:13px;color:#0F172A;">
                        Catatan persetujuan: {{ $approvedNote }}
                    </p>
                @else
                    <p style="margin:0;font-size:12.5px;color:#475569;">
                        @if ($st === 'approved')
                            Booking telah disetujui dan jadwal ruangan sudah tercatat.
                        @elseif ($st === 'rejected')
                            Booking ditolak oleh admin tanpa catatan tambahan.
                        @elseif ($st === 'cancelled')
                            Booking telah dibatalkan.
                        @else
                            Menunggu tinjauan dan persetujuan dari admin.
                        @endif
                    </p>
                @endif
            </div>

            <!-- Aksi Batalkan (untuk User) -->
            @if (!($isAdmin ?? false) && in_array($st, ['pending', 'approved']) && Route::has('bookings.cancel'))
                <div style="margin-top:18px;padding-top:16px;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;">
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                onclick="return confirm('Batalkan booking ini?')"
                                style="padding:8px 14px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12.5px;font-weight:600;cursor:pointer;">
                            Batalkan Booking
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Informasi Ruangan, Lokasi, Kapasitas & Fasilitas -->
        <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
            <div style="height:190px;background:#EEF4FA;overflow:hidden;">
                @if ($photoUrls->isNotEmpty())
                    <img src="{{ $photoUrls->first() }}"
                         alt="{{ $room->name ?? 'Ruang Meeting' }}"
                         style="width:100%;height:100%;object-fit:cover;display:block;">
                @else
                    <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#64748B;font-size:12.5px;">
                        Belum ada foto ruangan
                    </div>
                @endif
            </div>

            <div style="padding:18px 20px;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;">
                    <div>
                        <div style="font-size:11px;font-weight:600;color:#64748B;">Ruangan</div>
                        <div style="font-size:17px;font-weight:700;color:#0F172A;">{{ $room->name ?? '-' }}</div>
                    </div>
                    <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;">
                        {{ $room->capacity ?? 0 }} Orang
                    </span>
                </div>

                <div style="margin-top:14px;display:flex;flex-direction:column;gap:10px;font-size:13px;">
                    <div>
                        <span style="font-weight:600;color:#334155;">Lokasi:</span>
                        <span style="color:#475569;">{{ $room->location ?? 'Lokasi belum diatur' }}</span>
                    </div>

                    <div>
                        <span style="font-weight:600;color:#334155;">Kapasitas:</span>
                        <span style="color:#475569;">{{ $room->capacity ?? 0 }} Orang</span>
                    </div>

                    <div>
                        <span style="font-weight:600;color:#334155;">Fasilitas:</span>
                        <span style="color:#475569;">{{ $facilitiesText }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
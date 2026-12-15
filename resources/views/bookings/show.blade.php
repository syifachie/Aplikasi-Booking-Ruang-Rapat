<x-app-layout>
    @php
        $room = $booking->room;
        $st = $booking->status ?? 'approved';
        $stLabel = match($st) {
            'approved' => 'Diterima Otomatis',
            'rejected' => 'Ditolak Otomatis (Bentrok)',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($st),
        };

        $dateText = !empty($booking->booking_date)
            ? \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y')
            : ($booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->translatedFormat('l, d F Y') : '-');

        $startTimeText = $booking->start_time ? \Carbon\Carbon::parse($booking->start_time)->format('H:i') : '-';
        $endTimeText = $booking->end_time ? \Carbon\Carbon::parse($booking->end_time)->format('H:i') : '-';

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
    @endphp

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Detail Pesan Booking {{ $booking->booking_code ? '• ' . $booking->booking_code : '' }}
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Informasi lengkap pemesan, divisi, ruangan, jadwal jam, dan status keputusan sistem.
            </p>
        </div>

        <a href="{{ route('admin.bookings.history') }}"
           style="display:inline-flex;align-items:center;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
            ← Kembali ke Pesan &amp; Riwayat
        </a>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:20px;align-items:start;">
        <!-- Kolom Kiri: Detail Pemesanan -->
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

                <span style="padding:4px 12px;border-radius:999px;font-size:11.5px;font-weight:700;white-space:nowrap;background:{{ $st === 'approved' ? '#DCFCE7' : ($st === 'rejected' ? '#FFE4E6' : '#F1F5F9') }};color:{{ $st === 'approved' ? '#166534' : ($st === 'rejected' ? '#9F1239' : '#475569') }};">
                    {{ $stLabel }}
                </span>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(170px, 1fr));gap:14px;margin-top:16px;">
                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Nama Pemesan</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $booking->display_requester_name }}</div>
                </div>

                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Divisi</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F3D6E;">{{ $booking->display_division_name }}</div>
                </div>

                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Tanggal Meeting</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $dateText }}</div>
                </div>

                <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;">
                    <div style="font-size:11px;font-weight:600;color:#64748B;">Waktu Pelaksanaan</div>
                    <div style="margin-top:4px;font-size:13.5px;font-weight:700;color:#0F172A;">{{ $startTimeText }} - {{ $endTimeText }} WIB</div>
                </div>
            </div>

            <div style="margin-top:18px;padding:14px 16px;border-radius:12px;border:1px solid #CBD5E1;background:#EEF4FA;">
                <div style="font-size:12px;font-weight:700;color:#0F3D6E;margin-bottom:4px;">
                    Keterangan Keputusan Sistem
                </div>
                @if ($st === 'rejected' && !empty($booking->rejection_reason))
                    <p style="margin:0;font-size:13px;color:#9F1239;font-weight:600;">
                        {{ $booking->rejection_reason }}
                    </p>
                @elseif ($st === 'approved')
                    <p style="margin:0;font-size:12.5px;color:#334155;">
                        Booking diterima otomatis oleh sistem karena pengajuan ini masuk lebih dulu pada slot waktu tersebut.
                    </p>
                @else
                    <p style="margin:0;font-size:12.5px;color:#475569;">
                        Booking telah dibatalkan.
                    </p>
                @endif
            </div>

            @if ($st === 'approved')
                <div style="margin-top:18px;padding-top:16px;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;">
                    <form method="POST" action="{{ route('bookings.status', $booking) }}"
                          onsubmit="return confirm('Batalkan booking ini agar slot jam tersedia kembali?');">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit"
                                style="padding:8px 14px;border-radius:10px;border:1px solid #FECDD3;background:#FFF1F2;color:#BE123C;font-size:12.5px;font-weight:600;cursor:pointer;">
                            Batalkan Booking (Bebaskan Slot)
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Kolom Kanan: Informasi Ruangan -->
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
                        <span style="color:#475569;">{{ $room->facilities ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

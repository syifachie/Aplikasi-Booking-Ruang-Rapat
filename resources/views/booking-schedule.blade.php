@extends('layouts.public')

@section('title', 'Runtunan Jadwal Ruangan - Meeting Room Booking')
@section('search_placeholder', 'Cari ruangan, pemesan, divisi, atau agenda...')

@section('content')
@php
    $currentDate = $selectedDate ?? now()->format('Y-m-d');
@endphp

<!-- Header Halaman Jadwal -->
<div class="mrb-page-head">
    <div>
        <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
            Runtunan Jadwal Jam Ruangan
        </h1>
        <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
            Pantau jam berapa saja setiap ruangan sudah dibooking pada tanggal {{ \Carbon\Carbon::parse($currentDate)->translatedFormat('d F Y') }}. Klik slot <strong>Tersedia</strong> untuk langsung pesan.
        </p>
    </div>

    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
        <form method="GET" action="{{ route('booking.schedule') }}" style="display:flex;align-items:center;gap:8px;margin:0;">
            <input type="date"
                   name="date"
                   value="{{ $currentDate }}"
                   onchange="this.form.submit()"
                   style="padding:8px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:13px;color:#0F172A;">
            @if ($currentDate !== now()->format('Y-m-d'))
                <a href="{{ route('booking.schedule') }}"
                   style="padding:8px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12px;font-weight:600;text-decoration:none;">
                    Hari Ini
                </a>
            @endif
        </form>

        <a href="{{ route('booking.form', ['date' => $currentDate]) }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border-radius:10px;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none;">
            + Pesan Ruangan
        </a>
    </div>
</div>

<!-- Tabel Runtunan Jadwal Jam -->
<div class="mrb-schedule-box">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:15.5px;font-weight:700;color:#0F172A;">
                Jadwal Per Jam (08:00 - 17:00 WIB)
            </h2>
            <p style="margin:3px 0 0;font-size:12px;color:#64748B;">
                Slot yang terisi otomatis menampilkan pemesan dan divisinya.
            </p>
        </div>

        <div style="display:flex;align-items:center;gap:14px;font-size:11.5px;font-weight:600;color:#475569;">
            <span style="display:inline-flex;align-items:center;gap:5px;">
                <span style="width:9px;height:9px;border-radius:999px;background:#10B981;display:inline-block;"></span> Tersedia
            </span>
            <span style="display:inline-flex;align-items:center;gap:5px;">
                <span style="width:9px;height:9px;border-radius:999px;background:#E11D48;display:inline-block;"></span> Terpakai
            </span>
        </div>
    </div>

    @if ($rooms->isEmpty())
        <div style="padding:36px;text-align:center;font-size:13px;color:#64748B;background:#F8FAFC;border-radius:12px;border:1px dashed #CBD5E1;">
            Belum ada ruangan aktif yang tersedia.
        </div>
    @else
        <div class="mrb-table-wrap">
            <table class="mrb-table">
                <thead>
                    <tr>
                        <th style="width:130px;white-space:nowrap;">Runtunan Jam</th>
                        @foreach ($rooms as $room)
                            <th style="min-width:200px;">
                                <div style="color:#0F172A;">{{ $room->name }}</div>
                                <div style="font-size:10.5px;font-weight:500;color:#64748B;">
                                    {{ $room->capacity }} Orang • {{ $room->location ?? '-' }}
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($timeSlots as $slotStart => $slotEnd)
                        @php
                            $slotStartCarbon = \Carbon\Carbon::parse($currentDate . ' ' . $slotStart);
                            $slotEndCarbon = \Carbon\Carbon::parse($currentDate . ' ' . $slotEnd);
                            $slotStartMin = ($slotStartCarbon->hour * 60) + $slotStartCarbon->minute;
                            $slotEndMin = ($slotEndCarbon->hour * 60) + $slotEndCarbon->minute;
                        @endphp
                        <tr>
                            <td style="font-weight:700;color:#0F3D6E;background:#F8FAFC;white-space:nowrap;">
                                {{ $slotStart }} - {{ $slotEnd }}
                            </td>
                            @foreach ($rooms as $room)
                                @php
                                    $occupant = collect($room->bookings ?? [])->first(function ($b) use ($slotStartMin, $slotEndMin) {
                                        $bStart = \Carbon\Carbon::parse($b->start_time);
                                        $bEnd = \Carbon\Carbon::parse($b->end_time);
                                        $bStartMin = ($bStart->hour * 60) + $bStart->minute;
                                        $bEndMin = ($bEnd->hour * 60) + $bEnd->minute;
                                        return $slotStartMin < $bEndMin && $slotEndMin > $bStartMin;
                                    });
                                    $cellKeywords = strtolower(trim(
                                        ($room->name ?? '') . ' ' .
                                        ($occupant ? ($occupant->display_requester_name . ' ' . $occupant->display_division_name . ' ' . ($occupant->title ?? '')) : 'tersedia')
                                    ));
                                @endphp
                                <td data-schedule-cell data-search-text="{{ $cellKeywords }}">
                                    @if ($occupant)
                                        <div style="background:#FFF1F2;border:1px solid #FECDD3;border-radius:8px;padding:7px 9px;">
                                            <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                                                <span style="font-size:10px;font-weight:700;color:#BE123C;">Terpakai</span>
                                                <span style="font-size:10px;font-weight:600;background:#FFE4E6;color:#9F1239;padding:1px 6px;border-radius:999px;">
                                                    {{ $occupant->display_division_name }}
                                                </span>
                                            </div>
                                            <div style="font-weight:700;color:#0F172A;margin-top:3px;">{{ $occupant->display_requester_name }}</div>
                                            <div style="font-size:10.5px;color:#475569;">{{ $occupant->title ?? 'Rapat' }}</div>
                                        </div>
                                    @else
                                        <a href="{{ route('booking.form', ['date' => $currentDate, 'room_id' => $room->id, 'slot' => $slotStart]) }}"
                                           style="display:block;text-decoration:none;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:8px;padding:7px 9px;transition:background 0.15s ease;">
                                            <div style="font-size:10.5px;font-weight:700;color:#047857;">Tersedia</div>
                                            <div style="font-size:10px;color:#059669;">Klik untuk pesan jam ini →</div>
                                        </a>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Daftar Urutan Booking Terdaftar -->
<div class="mrb-schedule-box" style="margin-top:20px;">
    <h2 style="margin:0 0 12px;font-size:15.5px;font-weight:700;color:#0F172A;">
        Daftar Urutan Booking Hari Ini ({{ $todaySchedules->count() }} Jadwal)
    </h2>

    @if ($todaySchedules->isEmpty())
        <p style="margin:0;font-size:12.5px;color:#64748B;">
            Belum ada ruangan yang dibooking pada tanggal ini.
        </p>
    @else
        <div style="display:flex;flex-direction:column;gap:8px;">
            @foreach ($todaySchedules as $sched)
                @php
                    $rowText = strtolower(trim(($sched->room->name ?? '') . ' ' . $sched->display_requester_name . ' ' . $sched->display_division_name . ' ' . ($sched->title ?? '')));
                @endphp
                <div data-schedule-row data-search-text="{{ $rowText }}"
                     style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding:10px 14px;border-radius:10px;background:#F8FAFC;border:1px solid #E2E8F0;font-size:12.5px;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                        <span style="padding:4px 10px;border-radius:8px;background:#0F3D6E;color:#FFFFFF;font-weight:700;font-size:11.5px;">
                            {{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sched->end_time)->format('H:i') }} WIB
                        </span>
                        <strong style="color:#0F172A;">{{ $sched->room->name ?? '-' }}</strong>
                        <span style="color:#64748B;">•</span>
                        <span style="font-weight:600;color:#0F3D6E;">{{ $sched->display_requester_name }}</span>
                        <span style="padding:2px 8px;border-radius:999px;background:#EEF4FA;color:#0F3D6E;font-size:11px;font-weight:600;">
                            {{ $sched->display_division_name }}
                        </span>
                    </div>
                    <span style="color:#475569;font-size:12px;">{{ $sched->title ?? 'Rapat' }}</span>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    window.onPublicSearch = function (keyword) {
        const q = String(keyword || '').toLowerCase().trim();
        document.querySelectorAll('[data-schedule-row]').forEach(function (row) {
            const text = row.getAttribute('data-search-text') || '';
            row.style.display = (!q || text.indexOf(q) !== -1) ? 'flex' : 'none';
        });
        document.querySelectorAll('[data-schedule-cell]').forEach(function (cell) {
            const text = cell.getAttribute('data-search-text') || '';
            cell.style.opacity = (!q || text.indexOf(q) !== -1) ? '1' : '0.35';
        });
    };
</script>
@endpush

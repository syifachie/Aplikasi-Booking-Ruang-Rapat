<x-app-layout>
    @php
        $currentStatus = request('status');
        $currentRoomId = request('room_id');
        $currentDivisionId = request('division_id');
        $currentDate = request('date');
        $currentSearch = request('search');
        $hasFilter = filled($currentStatus) || filled($currentRoomId) || filled($currentDivisionId) || filled($currentDate) || filled($currentSearch);
    @endphp

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Pesan Masuk &amp; Riwayat Booking
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Semua pengajuan dari formulir booking diproses otomatis oleh sistem (siapa cepat dia dapat) dan tercatat di sini.
            </p>
        </div>

        @if (($unreadCount ?? 0) > 0)
            <form method="POST" action="{{ route('admin.bookings.mark-read') }}" style="margin:0;">
                @csrf
                <button type="submit"
                        style="padding:9px 14px;border-radius:10px;border:1px solid #0F3D6E;background:#FFFFFF;color:#0F3D6E;font-size:12.5px;font-weight:600;cursor:pointer;">
                    Tandai Semua Dibaca ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </div>

    <!-- Tab Filter Status -->
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
        <a href="{{ route('admin.bookings.history', request()->except(['status', 'page'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ empty($currentStatus) ? '#0F3D6E' : '#CBD5E1' }};background:{{ empty($currentStatus) ? '#0F3D6E' : '#FFFFFF' }};color:{{ empty($currentStatus) ? '#FFFFFF' : '#334155' }};">
            Semua
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'approved'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'approved' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'approved' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'approved' ? '#FFFFFF' : '#334155' }};">
            Diterima
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'rejected'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'rejected' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'rejected' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'rejected' ? '#FFFFFF' : '#334155' }};">
            Ditolak (Bentrok)
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'cancelled'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'cancelled' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'cancelled' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'cancelled' ? '#FFFFFF' : '#334155' }};">
            Dibatalkan
        </a>
    </div>

    <!-- Form Filter Lanjutan -->
    <form method="GET" action="{{ route('admin.bookings.history') }}"
          style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:14px 16px;margin-bottom:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);display:grid;grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));gap:12px;align-items:end;">
        @if (filled($currentStatus))
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif

        <div>
            <label for="history_room_id" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Ruangan
            </label>
            <select id="history_room_id" name="room_id"
                    style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
                <option value="">Semua Ruangan</option>
                @foreach ($rooms ?? [] as $room)
                    <option value="{{ $room->id }}" {{ (string) $currentRoomId === (string) $room->id ? 'selected' : '' }}>
                        {{ $room->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="history_division_id" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Divisi
            </label>
            <select id="history_division_id" name="division_id"
                    style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
                <option value="">Semua Divisi</option>
                @foreach ($divisions ?? [] as $division)
                    <option value="{{ $division->id }}" {{ (string) $currentDivisionId === (string) $division->id ? 'selected' : '' }}>
                        {{ $division->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="history_date" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Tanggal
            </label>
            <input id="history_date" type="date" name="date" value="{{ $currentDate }}"
                   style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
        </div>

        <div>
            <label for="history_search" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Cari Nama / Kode / Agenda
            </label>
            <input id="history_search" type="text" name="search" value="{{ $currentSearch }}"
                   placeholder="Cari nama, kode, ruang..."
                   style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
        </div>

        <div style="display:flex;align-items:center;gap:8px;">
            <button type="submit"
                    style="flex:1;padding:8px 14px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:12.5px;font-weight:600;cursor:pointer;">
                Filter
            </button>
            @if ($hasFilter)
                <a href="{{ route('admin.bookings.history') }}"
                   style="padding:8px 12px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12.5px;font-weight:600;text-decoration:none;">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;color:#475569;">
                        <th style="padding:12px 16px;">Kode</th>
                        <th style="padding:12px 16px;">Pemesan &amp; Divisi</th>
                        <th style="padding:12px 16px;">Ruangan</th>
                        <th style="padding:12px 16px;">Tanggal / Jam</th>
                        <th style="padding:12px 16px;">Keperluan &amp; Keterangan</th>
                        <th style="padding:12px 16px;">Status Sistem</th>
                        <th style="padding:12px 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        @php
                            $st = $booking->status ?? 'approved';
                            $stLabel = match($st) {
                                'approved' => 'Diterima',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                default => ucfirst($st),
                            };
                            $startFormatted = $booking->start_time
                                ? \Carbon\Carbon::parse($booking->start_time)->format('d M Y, H:i')
                                : ($booking->booking_date ?? '-');
                            $endFormatted = $booking->end_time
                                ? \Carbon\Carbon::parse($booking->end_time)->format('H:i')
                                : null;
                        @endphp
                        <tr style="border-bottom:1px solid #F1F5F9;background:{{ !$booking->is_read_by_admin ? '#F0F7FF' : '#FFFFFF' }};">
                            <td style="padding:12px 16px;white-space:nowrap;">
                                <div style="font-weight:700;color:#0F3D6E;">{{ $booking->booking_code ?? ('#' . $booking->id) }}</div>
                                @if (!$booking->is_read_by_admin)
                                    <span style="display:inline-block;margin-top:3px;padding:1px 6px;border-radius:999px;background:#DC2626;color:#FFFFFF;font-size:10px;font-weight:700;">
                                        Baru
                                    </span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="font-weight:700;color:#0F172A;">{{ $booking->display_requester_name }}</div>
                                <span style="display:inline-block;margin-top:2px;padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;">
                                    {{ $booking->display_division_name }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;font-weight:600;color:#0F172A;">
                                {{ $booking->room->name ?? '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#475569;white-space:nowrap;">
                                {{ $startFormatted }}{{ $endFormatted ? ' - '.$endFormatted : '' }}
                            </td>
                            <td style="padding:12px 16px;color:#475569;">
                                <div style="font-weight:500;color:#0F172A;">{{ $booking->title ?? '-' }}</div>
                                @if ($st === 'rejected' && !empty($booking->rejection_reason))
                                    <div style="margin-top:4px;font-size:11.5px;color:#9F1239;background:#FFE4E6;padding:4px 8px;border-radius:7px;display:inline-block;">
                                        {{ $booking->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ $st === 'approved' ? '#DCFCE7' : ($st === 'rejected' ? '#FFE4E6' : '#F1F5F9') }};color:{{ $st === 'approved' ? '#166534' : ($st === 'rejected' ? '#9F1239' : '#475569') }};">
                                    {{ $stLabel }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       style="padding:5px 10px;border-radius:8px;border:1px solid #0F3D6E;background:#FFFFFF;color:#0F3D6E;font-size:11.5px;font-weight:600;text-decoration:none;">
                                        Detail
                                    </a>

                                    @if (!$booking->is_read_by_admin)
                                        <form method="POST" action="{{ route('admin.bookings.read', $booking) }}" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    style="padding:5px 10px;border-radius:8px;border:1px solid #CBD5E1;background:#F8FAFC;color:#334155;font-size:11.5px;font-weight:600;cursor:pointer;">
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    @endif

                                    @if ($st === 'approved')
                                        <form method="POST" action="{{ route('bookings.status', $booking) }}" style="margin:0;"
                                              onsubmit="return confirm('Batalkan booking ini agar slot jam tersedia kembali di formulir?');">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit"
                                                    style="padding:5px 10px;border-radius:8px;border:1px solid #FECDD3;background:#FFF1F2;color:#BE123C;font-size:11.5px;font-weight:600;cursor:pointer;">
                                                Batalkan Slot
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:28px 16px;text-align:center;color:#64748B;">
                                Belum ada pesan booking yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($bookings, 'hasPages') && $bookings->hasPages())
        <div style="margin-top:16px;">
            {{ $bookings->links() }}
        </div>
    @endif
</x-app-layout>

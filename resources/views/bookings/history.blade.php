<x-app-layout>
    @php
        $currentStatus = request('status');
        $currentRoomId = request('room_id');
        $currentDate = request('date');
        $currentSearch = request('search');
        $hasFilter = filled($currentStatus) || filled($currentRoomId) || filled($currentDate) || filled($currentSearch);
    @endphp

    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                Riwayat &amp; Laporan Booking
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Kelola persetujuan, catatan admin, alasan penolakan, dan saring riwayat peminjaman ruang rapat
            </p>
        </div>
    </div>

    @if (session('status'))
        <div style="margin-bottom:16px;border-radius:12px;border:1px solid #CBD5E1;background:#EEF4FA;padding:12px 16px;font-size:13px;font-weight:600;color:#0F3D6E;">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div style="margin-bottom:16px;border-radius:12px;border:1px solid #CBD5E1;background:#F1F5F9;padding:12px 16px;font-size:13px;font-weight:600;color:#0F172A;">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom:16px;border-radius:12px;border:1px solid #CBD5E1;background:#F1F5F9;padding:12px 16px;font-size:13px;color:#0F172A;">
            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tab Filter Status -->
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
        <a href="{{ route('admin.bookings.history', request()->except(['status', 'page'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ empty($currentStatus) ? '#0F3D6E' : '#CBD5E1' }};background:{{ empty($currentStatus) ? '#0F3D6E' : '#FFFFFF' }};color:{{ empty($currentStatus) ? '#FFFFFF' : '#334155' }};">
            Semua
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'pending'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'pending' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'pending' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'pending' ? '#FFFFFF' : '#334155' }};">
            Pending
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'approved'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'approved' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'approved' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'approved' ? '#FFFFFF' : '#334155' }};">
            Approved
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'rejected'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'rejected' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'rejected' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'rejected' ? '#FFFFFF' : '#334155' }};">
            Rejected
        </a>
        <a href="{{ route('admin.bookings.history', array_merge(request()->except(['status', 'page']), ['status' => 'cancelled'])) }}"
           style="padding:7px 14px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;border:1px solid {{ $currentStatus === 'cancelled' ? '#0F3D6E' : '#CBD5E1' }};background:{{ $currentStatus === 'cancelled' ? '#0F3D6E' : '#FFFFFF' }};color:{{ $currentStatus === 'cancelled' ? '#FFFFFF' : '#334155' }};">
            Cancelled
        </a>
    </div>

    <!-- Form Filter Lanjutan -->
    <form method="GET" action="{{ route('admin.bookings.history') }}"
          style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:14px 16px;margin-bottom:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);display:grid;grid-template-columns:repeat(auto-fit, minmax(175px, 1fr));gap:12px;align-items:end;">
        <div>
            <label for="history_status" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Status
            </label>
            <select id="history_status" name="status"
                    style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
                <option value="">Semua Status</option>
                <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                <option value="approved" {{ $currentStatus === 'approved' ? 'selected' : '' }}>Approved (Disetujui)</option>
                <option value="rejected" {{ $currentStatus === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled (Dibatalkan)</option>
            </select>
        </div>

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
            <label for="history_date" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Tanggal
            </label>
            <input id="history_date" type="date" name="date" value="{{ $currentDate }}"
                   style="width:100%;padding:8px 11px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:12.5px;color:#0F172A;">
        </div>

        <div>
            <label for="history_search" style="display:block;font-size:12px;font-weight:600;color:#334155;margin-bottom:5px;">
                Nama Peminjam / Agenda
            </label>
            <input id="history_search" type="text" name="search" value="{{ $currentSearch }}"
                   placeholder="Cari nama peminjam, ruang, agenda..."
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
                        <th style="padding:12px 16px;">Ruangan</th>
                        <th style="padding:12px 16px;">Peminjam</th>
                        <th style="padding:12px 16px;">Keperluan</th>
                        <th style="padding:12px 16px;">Tanggal / Waktu</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        @php
                            $st = $booking->status ?? 'pending';
                            $stLabel = match($st) {
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                default => 'Menunggu',
                            };
                            $startFormatted = $booking->start_time
                                ? \Carbon\Carbon::parse($booking->start_time)->format('d M Y, H:i')
                                : ($booking->booking_date ?? '-');
                            $endFormatted = $booking->end_time
                                ? \Carbon\Carbon::parse($booking->end_time)->format('H:i')
                                : null;
                            $approvedNote = $booking->admin_note ?? ($booking->notes ?? null);
                        @endphp
                        <tr style="border-bottom:1px solid #F1F5F9;">
                            <td style="padding:12px 16px;font-weight:600;color:#0F172A;">
                                {{ $booking->room->name ?? '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#334155;">
                                {{ $booking->user->name ?? ($booking->user_name ?? '-') }}
                            </td>
                            <td style="padding:12px 16px;color:#475569;">
                                <div>{{ $booking->title ?? '-' }}</div>
                                @if ($st === 'rejected' && !empty($booking->rejection_reason))
                                    <div style="margin-top:4px;font-size:11.5px;color:#0F3D6E;background:#EEF4FA;padding:4px 8px;border-radius:7px;display:inline-block;">
                                        Alasan ditolak: {{ $booking->rejection_reason }}
                                    </div>
                                @elseif ($st === 'approved' && !empty($approvedNote))
                                    <div style="margin-top:4px;font-size:11.5px;color:#0F3D6E;background:#EEF4FA;padding:4px 8px;border-radius:7px;display:inline-block;">
                                        Catatan persetujuan: {{ $approvedNote }}
                                    </div>
                                @endif
                            </td>
                            <td style="padding:12px 16px;color:#475569;white-space:nowrap;">
                                {{ $startFormatted }}{{ $endFormatted ? ' - '.$endFormatted : '' }}
                            </td>
                            <td style="padding:12px 16px;">
                                <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:{{ $st === 'approved' ? '#0F3D6E' : '#EEF4FA' }};color:{{ $st === 'approved' ? '#FFFFFF' : '#0F3D6E' }};">
                                    {{ $stLabel }}
                                </span>
                            </td>
                            <td style="padding:12px 16px;">
                                <div style="display:flex;flex-direction:column;gap:8px;min-width:235px;">
                                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                        @if (Route::has('bookings.show'))
                                            <a href="{{ route('bookings.show', $booking) }}"
                                               style="padding:5px 11px;border-radius:8px;border:1px solid #0F3D6E;background:#FFFFFF;color:#0F3D6E;font-size:11.5px;font-weight:600;text-decoration:none;">
                                                Detail
                                            </a>
                                        @endif
                                    </div>

                                    @if ($st !== 'approved' && Route::has('bookings.status'))
                                        <form method="POST" action="{{ route('bookings.status', $booking) }}" style="display:flex;flex-direction:column;gap:5px;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <input type="text"
                                                   name="admin_note"
                                                   placeholder="Catatan persetujuan (opsional)"
                                                   style="width:100%;padding:5px 8px;border-radius:8px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:11px;color:#0F172A;">
                                            <button type="submit"
                                                    style="align-self:flex-start;padding:5px 12px;border-radius:8px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:11.5px;font-weight:600;cursor:pointer;">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if ($st !== 'rejected' && Route::has('bookings.status'))
                                        <form method="POST" action="{{ route('bookings.status', $booking) }}" style="display:flex;flex-direction:column;gap:6px;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <input id="reason-{{ $booking->id }}"
                                                   type="text"
                                                   name="rejection_reason"
                                                   value="{{ old('rejection_reason') }}"
                                                   placeholder="Alasan penolakan (mis. Dipakai rapat pimpinan)"
                                                   style="width:100%;padding:6px 9px;border-radius:8px;border:1px solid #CBD5E1;background:#FFFFFF;font-size:11.5px;color:#0F172A;">
                                            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                                <button type="submit"
                                                        style="padding:5px 12px;border-radius:8px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:11.5px;font-weight:600;cursor:pointer;">
                                                    Tolak
                                                </button>
                                                <button type="button"
                                                        onclick="document.getElementById('reason-{{ $booking->id }}').value = 'Ruangan dipakai rapat pimpinan'"
                                                        style="padding:4px 8px;border-radius:7px;border:1px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:10.5px;cursor:pointer;">
                                                    Rapat Pimpinan
                                                </button>
                                                <button type="button"
                                                        onclick="document.getElementById('reason-{{ $booking->id }}').value = 'Bentrok dengan agenda internal'"
                                                        style="padding:4px 8px;border-radius:7px;border:1px solid #E2E8F0;background:#F8FAFC;color:#475569;font-size:10.5px;cursor:pointer;">
                                                    Bentrok Agenda
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:28px 16px;text-align:center;color:#64748B;">
                                Tidak ada data riwayat booking yang sesuai dengan filter.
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
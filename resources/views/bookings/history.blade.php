<x-app-layout>
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:20px;">
        <div>
            <h1 style="margin:0;font-size:24px;font-weight:700;color:#1E1B3A;">
                Riwayat Booking
            </h1>
            <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                Daftar riwayat peminjaman ruang rapat
            </p>
        </div>
    </div>

    <div style="background:#FFFFFF;border-radius:18px;border:1px solid #E2E8F0;overflow:hidden;">
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;text-align:left;">
                <thead>
                    <tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;color:#475569;">
                        <th style="padding:12px 16px;">Ruangan</th>
                        <th style="padding:12px 16px;">Peminjam</th>
                        <th style="padding:12px 16px;">Tanggal / Waktu</th>
                        <th style="padding:12px 16px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr style="border-bottom:1px solid #F1F5F9;">
                            <td style="padding:12px 16px;font-weight:600;color:#1E1B3A;">
                                {{ $booking->room->name ?? '-' }}
                            </td>
                            <td style="padding:12px 16px;color:#334155;">
                                {{ $booking->user->name ?? ($booking->user_name ?? '-') }}
                            </td>
                            <td style="padding:12px 16px;color:#475569;">
                                {{ $booking->booking_date ?? ($booking->start_time ?? $booking->created_at) }}
                            </td>
                            <td style="padding:12px 16px;">
                                <span style="padding:3px 10px;border-radius:999px;font-size:11px;font-weight:600;background:#F1F5F9;color:#334155;">
                                    {{ $booking->status ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding:28px 16px;text-align:center;color:#64748B;">
                                Belum ada riwayat booking.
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
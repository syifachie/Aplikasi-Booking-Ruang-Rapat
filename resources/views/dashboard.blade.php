<x-app-layout>
    @php
        $currentDate = $selectedDate ?? now()->format('Y-m-d');
    @endphp

    <div style="background:#F8FAFC;color:#0F172A;border-radius:16px;padding:4px;">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px;margin-bottom:20px;">
            <div>
                <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                    Dashboard Administrator
                </h1>
                <p style="margin:4px 0 0;font-size:13.5px;color:#64748B;">
                    Pantau pesan booking masuk otomatis, jadwal ruangan ({{ \Carbon\Carbon::parse($currentDate)->translatedFormat('d F Y') }}), serta kelola ruangan &amp; divisi.
                </p>
            </div>

            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                <form method="GET" action="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:8px;margin:0;">
                    <input type="date" id="date" name="date" value="{{ $currentDate }}"
                           onchange="this.form.submit()"
                           style="padding:8px 12px;border-radius:10px;border:1px solid #E2E8F0;background:#FFFFFF;font-size:13px;color:#0F172A;">
                    @if ($currentDate !== now()->format('Y-m-d'))
                        <a href="{{ route('dashboard') }}"
                           style="padding:8px 12px;border-radius:10px;border:1px solid #E2E8F0;background:#FFFFFF;font-size:12px;font-weight:600;color:#475569;text-decoration:none;">
                            Hari Ini
                        </a>
                    @endif
                </form>

                <a href="{{ route('booking.form') }}"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:10px;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;text-decoration:none;">
                    Buka Formulir Booking
                </a>
            </div>
        </div>

        <!-- Ringkasan Kartu Statistik -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:16px;margin-bottom:20px;">
            <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
                <div style="font-size:12px;font-weight:600;color:#64748B;">Total Ruangan</div>
                <div style="font-size:26px;font-weight:700;color:#0F3D6E;margin-top:4px;">{{ $totalRoomsCount ?? 0 }}</div>
                <a href="{{ route('rooms.index') }}" style="display:inline-block;margin-top:6px;font-size:11.5px;font-weight:600;color:#0F3D6E;text-decoration:none;">Kelola Ruangan →</a>
            </div>

            <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
                <div style="font-size:12px;font-weight:600;color:#64748B;">Divisi Aktif</div>
                <div style="font-size:26px;font-weight:700;color:#0F3D6E;margin-top:4px;">{{ $totalDivisionsCount ?? 0 }}</div>
                <a href="{{ route('divisions.index') }}" style="display:inline-block;margin-top:6px;font-size:11.5px;font-weight:600;color:#0F3D6E;text-decoration:none;">CRUD Divisi →</a>
            </div>

            <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
                <div style="font-size:12px;font-weight:600;color:#64748B;">Booking Hari Ini (Diterima)</div>
                <div style="font-size:26px;font-weight:700;color:#047857;margin-top:4px;">{{ $todayBookingsCount ?? 0 }}</div>
                <div style="margin-top:6px;font-size:11.5px;color:#64748B;">Total disetujui sistem: {{ $approvedCount ?? 0 }}</div>
            </div>

            <div style="background:#FFFFFF;border:1px solid #E2E8F0;border-radius:14px;padding:18px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
                <div style="font-size:12px;font-weight:600;color:#64748B;">Pesan Masuk Baru</div>
                <div style="font-size:26px;font-weight:700;color:{{ ($unreadMessagesCount ?? 0) > 0 ? '#DC2626' : '#0F172A' }};margin-top:4px;">{{ $unreadMessagesCount ?? 0 }}</div>
                <div style="margin-top:6px;font-size:11.5px;color:#64748B;">Ditolak sistem (bentrok): {{ $rejectedCount ?? 0 }}</div>
            </div>
        </div>

        <!-- Pesan Booking Masuk (Dari Formulir Publik, Diproses Otomatis oleh Sistem) -->
        <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;padding:20px;margin-bottom:20px;box-shadow:0 1px 3px rgba(15,23,42,0.04);">
            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
                <div>
                    <h2 style="margin:0;font-size:16px;font-weight:700;color:#0F172A;">
                        Pesan Booking Masuk Terbaru
                    </h2>
                    <p style="margin:3px 0 0;font-size:12px;color:#64748B;">
                        Setiap pengajuan formulir diproses otomatis oleh sistem (siapa cepat dia dapat) dan langsung masuk ke kotak pesan admin.
                    </p>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    @if (($unreadMessagesCount ?? 0) > 0)
                        <form method="POST" action="{{ route('admin.bookings.mark-read') }}" style="margin:0;">
                            @csrf
                            <button type="submit"
                                    style="padding:7px 12px;border-radius:9px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F3D6E;font-size:12px;font-weight:600;cursor:pointer;">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.bookings.history') }}"
                       style="padding:7px 12px;border-radius:9px;background:#EEF4FA;color:#0F3D6E;font-size:12px;font-weight:600;text-decoration:none;">
                        Lihat Semua Pesan →
                    </a>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;">
                @forelse ($incomingMessages ?? collect() as $msg)
                    @php
                        $isApproved = $msg->status === 'approved';
                        $isRejected = $msg->status === 'rejected';
                        $stLabel = match($msg->status) {
                            'approved' => 'Diterima Sistem',
                            'rejected' => 'Ditolak (Bentrok)',
                            'cancelled' => 'Dibatalkan',
                            default => ucfirst($msg->status),
                        };
                    @endphp
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:12px;border:1px solid {{ !$msg->is_read_by_admin ? '#93C5FD' : '#E2E8F0' }};background:{{ !$msg->is_read_by_admin ? '#F0F7FF' : '#FFFFFF' }};">
                        <div style="min-width:0;flex:1;">
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                                @if (!$msg->is_read_by_admin)
                                    <span style="width:8px;height:8px;border-radius:999px;background:#DC2626;display:inline-block;"></span>
                                @endif
                                <span style="font-size:13px;font-weight:700;color:#0F172A;">
                                    {{ $msg->display_requester_name }}
                                </span>
                                <span style="padding:2px 8px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;">
                                    Divisi {{ $msg->display_division_name }}
                                </span>
                                <span style="font-size:12px;color:#475569;">
                                    • {{ $msg->room->name ?? '-' }}
                                </span>
                                <span style="font-size:11.5px;font-weight:600;color:#0F3D6E;">
                                    ({{ \Carbon\Carbon::parse($msg->start_time)->format('d M Y, H:i') }} - {{ \Carbon\Carbon::parse($msg->end_time)->format('H:i') }})
                                </span>
                            </div>
                            <div style="font-size:12px;color:#475569;margin-top:4px;">
                                Keperluan: <strong>{{ $msg->title ?? '-' }}</strong>
                                @if ($isRejected && $msg->rejection_reason)
                                    — <span style="color:#BE123C;">{{ $msg->rejection_reason }}</span>
                                @endif
                            </div>
                        </div>

                        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
                            <span style="padding:4px 10px;border-radius:999px;font-size:11px;font-weight:700;background:{{ $isApproved ? '#DCFCE7' : ($isRejected ? '#FFE4E6' : '#F1F5F9') }};color:{{ $isApproved ? '#166534' : ($isRejected ? '#9F1239' : '#475569') }};">
                                {{ $stLabel }}
                            </span>
                            <a href="{{ route('bookings.show', $msg) }}"
                               style="padding:5px 10px;border-radius:8px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F3D6E;font-size:11.5px;font-weight:600;text-decoration:none;">
                                Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <p style="font-size:13px;color:#64748B;text-align:center;padding:24px 0;margin:0;">
                        Belum ada pesan booking yang masuk dari formulir.
                    </p>
                @endforelse
            </div>
        </div>

        <!-- Grafik & Jadwal Hari Ini -->
        <div style="display:grid;grid-template-columns:repeat(12, minmax(0, 1fr));gap:16px;margin-bottom:20px;">
            <div style="grid-column:span 12;background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;padding:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:15px;font-weight:700;color:#0F172A;">Grafik Booking Diterima (7 Hari Terakhir)</h2>
                    <span style="font-size:11.5px;color:#64748B;background:#F1F5F9;padding:4px 10px;border-radius:999px;">Mingguan</span>
                </div>
                <div style="height:210px;">
                    <canvas id="usageChart"></canvas>
                </div>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:16px;margin-bottom:20px;">
            <!-- Jadwal Hari Ini -->
            <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;padding:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:15px;font-weight:700;color:#0F172A;">Runtunan Jadwal Hari Ini</h2>
                    <a href="{{ route('admin.bookings.history', ['date' => $currentDate]) }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">Lihat Semua →</a>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    @forelse ($todaySchedules ?? collect() as $schedule)
                        <div style="display:flex;align-items:flex-start;gap:10px;font-size:12px;border-bottom:1px solid #F1F5F9;padding-bottom:8px;">
                            <div style="font-weight:700;color:#0F3D6E;width:92px;flex-shrink:0;">
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                            </div>
                            <div style="min-width:0;">
                                <div style="font-weight:700;color:#0F172A;">{{ $schedule->room->name ?? '-' }} — {{ $schedule->display_requester_name }} ({{ $schedule->display_division_name }})</div>
                                <div style="color:#64748B;">{{ $schedule->title ?? 'Rapat' }}</div>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:12px;color:#64748B;text-align:center;padding:24px 0;margin:0;">Belum ada jadwal pada tanggal ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Daftar Divisi Cepat -->
            <div style="background:#FFFFFF;border-radius:14px;border:1px solid #E2E8F0;padding:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
                    <h2 style="margin:0;font-size:15px;font-weight:700;color:#0F172A;">Daftar Divisi</h2>
                    <a href="{{ route('divisions.index') }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">Kelola Divisi →</a>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    @forelse ($divisions ?? collect() as $div)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 12px;border-radius:10px;background:#F8FAFC;border:1px solid #E2E8F0;font-size:12.5px;">
                            <div>
                                <span style="font-weight:700;color:#0F172A;">{{ $div->name }}</span>
                                <span style="color:#64748B;font-size:11.5px;margin-left:6px;">({{ $div->bookings_count ?? 0 }} booking)</span>
                            </div>
                            <span style="padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:600;background:{{ $div->is_active ? '#0F3D6E' : '#E2E8F0' }};color:{{ $div->is_active ? '#FFFFFF' : '#475569' }};">
                                {{ $div->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    @empty
                        <p style="font-size:12px;color:#64748B;text-align:center;padding:24px 0;margin:0;">Belum ada divisi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('usageChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels ?? []),
                    datasets: [{
                        label: 'Booking Diterima',
                        data: @json($chartValues ?? []),
                        borderColor: '#0F3D6E',
                        backgroundColor: 'rgba(15, 61, 110, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#0F3D6E',
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
</x-app-layout>

<x-app-layout>
    <style>
        :root {
            --brand-navy: #0F3D6E;
            --brand-navy-dark: #0A2A4C;
            --brand-navy-soft: #EEF4FA;
            --surface-page: #F8FAFC;
            --surface-card: #FFFFFF;
            --surface-muted: #F1F5F9;
            --border-subtle: #E2E8F0;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #64748B;
        }

        .dash-wrap {
            background: var(--surface-page);
            color: var(--text-primary);
            border-radius: 16px;
            padding: 4px;
        }

        .dash-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .dash-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .dash-subtitle {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .dash-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .dash-date-input {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            background: var(--surface-card);
            font-size: 13px;
            color: var(--text-primary);
        }

        .dash-btn-outline {
            padding: 8px 12px;
            border-radius: 10px;
            border: 1px solid var(--border-subtle);
            background: var(--surface-card);
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            text-decoration: none;
        }

        .dash-btn-outline:hover {
            border-color: var(--brand-navy);
            color: var(--brand-navy);
        }

        .dash-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: 10px;
            background: var(--brand-navy);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .dash-btn-primary:hover {
            background: var(--brand-navy-dark);
        }

        .stat-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .stat-card-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: var(--brand-navy-soft);
            color: var(--brand-navy);
        }

        .stat-icon.is-muted {
            background: var(--surface-muted);
            color: var(--text-secondary);
        }

        .stat-icon svg {
            width: 20px;
            height: 20px;
        }

        .stat-num {
            font-size: 24px;
            font-weight: 700;
            color: var(--brand-navy);
            line-height: 1.15;
        }

        .stat-num.is-dark {
            color: var(--text-primary);
        }

        .stat-label {
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-top: 2px;
        }

        .mid-grid-12,
        .bot-grid-12 {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .col-12 { grid-column: span 12; }
        .col-4 { grid-column: span 4; }

        .dash-box {
            background: var(--surface-card);
            border-radius: 14px;
            border: 1px solid var(--border-subtle);
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .dash-box-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .dash-box-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .dash-pill {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--brand-navy);
            background: var(--brand-navy-soft);
            padding: 4px 10px;
            border-radius: 999px;
        }

        .dash-pill-muted {
            font-size: 11.5px;
            font-weight: 500;
            color: var(--text-secondary);
            background: var(--surface-muted);
            padding: 4px 10px;
            border-radius: 999px;
        }

        .dash-link {
            font-size: 12px;
            font-weight: 600;
            color: var(--brand-navy);
            text-decoration: none;
        }

        .dash-link:hover {
            text-decoration: underline;
        }

        .rooms-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .room-item-card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            overflow: hidden;
            background: var(--surface-card);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .room-photo-box {
            position: relative;
            height: 150px;
            background: var(--brand-navy-soft);
            overflow: hidden;
        }

        .room-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .room-badge-active {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: var(--brand-navy-soft);
            color: var(--brand-navy);
            border: 1px solid #CBD5E1;
        }

        .room-badge-inactive {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: var(--surface-muted);
            color: var(--text-secondary);
        }

        .room-btn-outline {
            margin-top: 12px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 8px 12px;
            border-radius: 9px;
            border: 1px solid var(--brand-navy);
            color: var(--brand-navy);
            background: var(--surface-card);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .room-btn-outline:hover {
            background: var(--brand-navy);
            color: #FFFFFF;
        }

        @media (max-width: 1100px) {
            .stat-grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .col-4 { grid-column: span 12; }
            .rooms-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 640px) {
            .stat-grid-4,
            .rooms-grid-3 { grid-template-columns: 1fr; }
        }
    </style>

    @php
        $currentDate = $selectedDate ?? now()->format('Y-m-d');
        $isAdmin = (Auth::user()->role ?? null) === 'admin';
    @endphp

    <div class="dash-wrap">
        <div class="dash-header">
            <div>
                <h1 class="dash-title">Selamat datang, {{ Auth::user()->name }}!</h1>
                <p class="dash-subtitle">
                    Berikut ringkasan aktivitas meeting room hari ini ({{ \Carbon\Carbon::parse($currentDate)->translatedFormat('d F Y') }}).
                </p>
            </div>

            <div class="dash-actions">
                <form method="GET" action="{{ route('dashboard') }}" style="display:flex;align-items:center;gap:8px;margin:0;">
                    <input type="date" id="date" name="date" value="{{ $currentDate }}"
                           onchange="this.form.submit()" class="dash-date-input">
                    @if ($currentDate !== now()->format('Y-m-d'))
                        <a href="{{ route('dashboard') }}" class="dash-btn-outline">
                            Hari Ini
                        </a>
                    @endif
                </form>

                @if (! $isAdmin && Route::has('bookings.create'))
                    <a href="{{ route('bookings.create', ['date' => $currentDate]) }}" class="dash-btn-primary">
                        <span>+</span>
                        <span>Pesan Ruangan</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="stat-grid-4">
            <div class="stat-card">
                <div class="stat-card-left">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18" />
                        </svg>
                    </div>
                    <div>
                        <div class="stat-num">{{ $totalRoomsCount ?? ($activeRoomsCount ?? 0) }}</div>
                        <div class="stat-label">Total Ruangan</div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-left">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25" />
                        </svg>
                    </div>
                    <div>
                        <div class="stat-num">{{ $todayBookingsCount ?? 0 }}</div>
                        <div class="stat-label">Booking Hari Ini</div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-left">
                    <div class="stat-icon is-muted">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="stat-num is-dark">{{ $pendingCount ?? 0 }}</div>
                        <div class="stat-label">Menunggu Persetujuan</div>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-card-left">
                    <div class="stat-icon">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <div>
                        <div class="stat-num">{{ $approvedCount ?? 0 }}</div>
                        <div class="stat-label">Booking Disetujui</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mid-grid-12">
            <div class="dash-box col-12">
                <div class="dash-box-head">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="width:9px;height:9px;border-radius:999px;background:#0F3D6E;display:inline-block;"></span>
                        <h2 class="dash-box-title">Grafik Penggunaan Ruangan</h2>
                    </div>
                    <span class="dash-pill-muted">7 Hari Terakhir</span>
                </div>

                <div style="height:220px;">
                    <canvas id="usageChart"></canvas>
                </div>
            </div>
        </div>

        <div class="bot-grid-12">
            <div class="dash-box col-4" style="display:flex;flex-direction:column;justify-content:space-between;">
                <div>
                    <div class="dash-box-head">
                        <h2 class="dash-box-title">Monitoring Penggunaan</h2>
                        <span class="dash-pill-muted">Keseluruhan</span>
                    </div>

                    <div style="display:flex;align-items:center;gap:20px;margin:14px 0;">
                        <div style="position:relative;width:104px;height:104px;border-radius:999px;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:conic-gradient(#0F3D6E {{ $utilizationRate ?? 0 }}%, #E2E8F0 0);">
                            <div style="width:76px;height:76px;border-radius:999px;background:#FFFFFF;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                                <span style="font-size:17px;font-weight:700;color:#0F3D6E;">{{ $utilizationRate ?? 0 }}%</span>
                                <span style="font-size:10px;color:#64748B;">Disetujui</span>
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:8px;font-size:12px;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="width:9px;height:9px;border-radius:999px;background:#0F3D6E;"></span>
                                <span style="color:#475569;">Disetujui:</span>
                                <strong style="color:#0F172A;">{{ $approvedCount ?? 0 }}</strong>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="width:9px;height:9px;border-radius:999px;background:#64748B;"></span>
                                <span style="color:#475569;">Menunggu:</span>
                                <strong style="color:#0F172A;">{{ $pendingCount ?? 0 }}</strong>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="width:9px;height:9px;border-radius:999px;background:#CBD5E1;"></span>
                                <span style="color:#475569;">Ditolak/Batal:</span>
                                <strong style="color:#0F172A;">{{ $rejectedOrCancelledCount ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                @if (($pendingCount ?? 0) > 0 && $isAdmin && Route::has('admin.bookings.history'))
                    <div style="margin-top:8px;padding-top:10px;border-top:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;font-size:12px;">
                        <span style="color:#475569;font-weight:600;">{{ $pendingCount }} pengajuan menunggu</span>
                        <a href="{{ route('admin.bookings.history') }}" class="dash-link">Lihat Riwayat →</a>
                    </div>
                @endif
            </div>

            <div class="dash-box col-4">
                <div class="dash-box-head">
                    <h2 class="dash-box-title">Jadwal Meeting Hari Ini</h2>
                    @if (! $isAdmin && Route::has('bookings.index'))
                        <a href="{{ route('bookings.index') }}" class="dash-link">Booking Saya →</a>
                    @elseif ($isAdmin && Route::has('admin.bookings.history'))
                        <a href="{{ route('admin.bookings.history') }}" class="dash-link">Lihat Riwayat →</a>
                    @endif
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;">
                    @forelse ($todaySchedules ?? collect() as $schedule)
                        <div style="display:flex;align-items:flex-start;gap:10px;font-size:12px;border-bottom:1px solid #F1F5F9;padding-bottom:8px;">
                            <div style="font-weight:600;color:#0F3D6E;width:88px;flex-shrink:0;">
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                            </div>
                            <span style="width:8px;height:8px;border-radius:999px;background:#0F3D6E;margin-top:5px;flex-shrink:0;"></span>
                            <div style="min-width:0;">
                                <div style="font-weight:700;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $schedule->title ?? ($schedule->purpose ?? 'Rapat') }}</div>
                                <div style="color:#64748B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $schedule->room->name ?? '-' }}</div>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:12px;color:#64748B;padding:28px 0;text-align:center;">Belum ada jadwal meeting pada tanggal ini.</p>
                    @endforelse
                </div>
            </div>

            <div class="dash-box col-4">
                <div class="dash-box-head">
                    <h2 class="dash-box-title">Booking Terbaru</h2>
                    @if ($isAdmin && Route::has('admin.bookings.history'))
                        <a href="{{ route('admin.bookings.history') }}" class="dash-link">Lihat Semua →</a>
                    @endif
                </div>

                <div style="display:flex;flex-direction:column;gap:10px;">
                    @forelse ($recentBookings ?? collect() as $item)
                        @php
                            $stLabel = match($item->status) {
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'cancelled' => 'Dibatalkan',
                                default => 'Menunggu',
                            };
                            $isApprovedBadge = $item->status === 'approved';
                        @endphp
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;border-bottom:1px solid #F1F5F9;padding-bottom:8px;">
                            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                                <div style="width:34px;height:34px;border-radius:999px;background:#EEF4FA;color:#0F3D6E;font-weight:700;font-size:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;text-transform:uppercase;">
                                    {{ substr($item->user->name ?? 'US', 0, 2) }}
                                </div>
                                <div style="min-width:0;">
                                    <div style="font-size:12px;font-weight:700;color:#0F172A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->user->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:#475569;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $item->title ?? ($item->purpose ?? 'Meeting') }}</div>
                                    <div style="font-size:10px;color:#64748B;">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('d M Y • H:i') }}
                                    </div>
                                </div>
                            </div>
                            <span class="{{ $isApprovedBadge ? 'dash-pill' : 'dash-pill-muted' }}" style="flex-shrink:0;">
                                {{ $stLabel }}
                            </span>
                        </div>
                    @empty
                        <p style="font-size:12px;color:#64748B;padding:28px 0;text-align:center;">Belum ada data pemesanan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @if (!empty($rooms))
            <div class="dash-box">
                <h2 class="dash-box-title" style="margin-bottom:14px;">
                    Ruang Meeting Tersedia ({{ \Carbon\Carbon::parse($currentDate)->format('d/m/Y') }})
                </h2>
                <div class="rooms-grid-3">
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
                        @endphp

                        <div class="room-item-card">
                            <div>
                                <div class="room-photo-box">
                                    @if ($photoUrls->isNotEmpty())
                                        <img src="{{ $photoUrls->first() }}" alt="{{ $room->name }}">
                                        @if ($photoUrls->count() > 1)
                                            <span style="position:absolute;bottom:8px;right:8px;padding:2px 8px;border-radius:999px;background:rgba(15,61,110,0.85);color:#FFFFFF;font-size:10.5px;font-weight:600;">
                                                +{{ $photoUrls->count() - 1 }} foto lain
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
                                            <div style="font-size:14px;font-weight:700;color:#0F172A;">{{ $room->name }}</div>
                                            <div style="font-size:12px;color:#64748B;">{{ $room->location ?? 'Lokasi belum diatur' }}</div>
                                        </div>
                                        <span class="{{ $room->is_active ? 'room-badge-active' : 'room-badge-inactive' }}">
                                            {{ $room->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </div>

                                    <div style="font-size:12px;color:#475569;margin-top:10px;">
                                        Kapasitas: <strong style="color:#0F172A;">{{ $room->capacity }} Orang</strong> • {{ $room->facilities ?? '-' }}
                                    </div>

                                    <div style="margin-top:10px;display:flex;flex-direction:column;gap:4px;">
                                        @forelse ($room->bookings as $bItem)
                                            <div style="font-size:11px;background:#EEF4FA;border-radius:8px;padding:6px 10px;display:flex;align-items:center;justify-content:space-between;">
                                                <span style="font-weight:600;color:#0F3D6E;">
                                                    {{ \Carbon\Carbon::parse($bItem->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($bItem->end_time)->format('H:i') }}
                                                </span>
                                                <span style="color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;">{{ $bItem->title ?? ($bItem->purpose ?? 'Rapat') }}</span>
                                            </div>
                                        @empty
                                            <div style="font-size:11px;color:#64748B;">Belum ada jadwal terpakai.</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            @if (! $isAdmin && $room->is_active && Route::has('bookings.create'))
                                <div style="padding:0 16px 16px;">
                                    <a href="{{ route('bookings.create', ['room_id' => $room->id, 'date' => $currentDate]) }}" class="room-btn-outline" style="width:100%;margin-top:0;">
                                        Pesan Ruang Ini
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p style="grid-column:1/-1;font-size:12px;color:#64748B;text-align:center;padding:16px 0;">Belum ada ruang rapat.</p>
                    @endforelse
                </div>
            </div>
        @endif
    </div>

    @php
        $defaultLabels = $chartLabels ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $defaultValues = $chartValues ?? [0, 0, 0, 0, 0, 0, 0];
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('usageChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($defaultLabels),
                    datasets: [{
                        label: 'Jumlah Booking',
                        data: @json($defaultValues),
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
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Meeting Room Booking - Formulir Pemesanan')</title>

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
            line-height: 1.45;
        }
        svg {
            display: inline-block;
            vertical-align: middle;
            flex-shrink: 0;
        }
        a { color: inherit; }

        .mrb-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        .mrb-sidebar {
            width: 256px;
            min-width: 256px;
            background-color: #0F3D6E;
            color: #E2E8F0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            z-index: 40;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .mrb-sidebar-brand {
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .mrb-brand-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.22);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mrb-brand-icon svg { width: 22px; height: 22px; }
        .mrb-nav {
            padding: 16px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
        }
        .mrb-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 500;
            color: #E2E8F0;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .mrb-nav-link-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }
        .mrb-nav-link svg { width: 18px; height: 18px; }
        .mrb-nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: #FFFFFF;
        }
        .mrb-nav-link.is-active {
            background: #FFFFFF;
            color: #0F3D6E;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
        }
        .mrb-sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.12);
        }

        .mrb-main-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: #F8FAFC;
        }
        .mrb-topbar {
            height: 64px;
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .mrb-content {
            padding: 24px 28px 40px;
            flex: 1;
        }
        .mrb-toggle-btn {
            display: none;
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 7px 10px;
            color: #334155;
            cursor: pointer;
        }
        .mrb-toggle-btn svg { width: 20px; height: 20px; }
        .mrb-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 35;
        }
        .mrb-sidebar-backdrop.is-open { display: block; }

        .mrb-page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 20px;
        }
        .mrb-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        .mrb-rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }
        .mrb-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .mrb-form-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            position: sticky;
            top: 84px;
        }
        .mrb-label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .mrb-input {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid #CBD5E1;
            background: #FFFFFF;
            font-size: 13px;
            color: #0F172A;
            font-family: inherit;
            outline: none;
        }
        .mrb-input:focus {
            border-color: #0F3D6E;
            box-shadow: 0 0 0 3px rgba(15, 61, 110, 0.1);
        }
        .mrb-slot-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
        }
        .slot-btn {
            padding: 8px 6px;
            border-radius: 9px;
            border: 1px solid #0F3D6E;
            background: #FFFFFF;
            color: #0F3D6E;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            font-family: inherit;
            transition: all 0.15s ease;
        }
        .slot-btn.is-available:hover { background: #EEF4FA; }
        .slot-btn.is-selected {
            background: #0F3D6E;
            color: #FFFFFF;
            border-color: #0F3D6E;
            box-shadow: 0 2px 8px rgba(15, 61, 110, 0.25);
        }
        .slot-btn.is-taken {
            border-color: #E2E8F0;
            background: #E2E8F0;
            color: #64748B;
            cursor: not-allowed;
        }
        .slot-sub {
            display: block;
            font-size: 9.5px;
            font-weight: 500;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mrb-schedule-box {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .mrb-table-wrap {
            overflow-x: auto;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
        }
        .mrb-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            text-align: left;
        }
        .mrb-table th {
            background: #F8FAFC;
            padding: 10px 12px;
            border-bottom: 1px solid #E2E8F0;
            border-right: 1px solid #E2E8F0;
            color: #334155;
            font-weight: 700;
        }
        .mrb-table th:last-child, .mrb-table td:last-child { border-right: none; }
        .mrb-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #F1F5F9;
            border-right: 1px solid #E2E8F0;
            vertical-align: top;
        }
        .mrb-table tr:last-child td { border-bottom: none; }

        .mrb-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.6);
            padding: 16px;
        }
        .mrb-modal-card {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            border-radius: 18px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.25);
            overflow: hidden;
        }

        @media (max-width: 1023px) {
            .mrb-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -264px;
                height: 100%;
                transition: left 0.2s ease;
            }
            .mrb-sidebar.is-open { left: 0; }
            .mrb-toggle-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .mrb-topbar { padding: 0 16px; }
            .mrb-content { padding: 18px 16px 32px; }
            .mrb-main-grid { grid-template-columns: 1fr; }
            .mrb-form-card { position: static; }
        }

        @media print {
            body * { visibility: hidden; }
            #bookingResultModal, #bookingResultModal * { visibility: visible; }
            #bookingResultModal {
                position: static !important;
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
@php
    $scheduleDate = $selectedDate ?? now()->format('Y-m-d');
    $todaySchedulesList = $todaySchedules ?? collect();
    $todaySchedulesCount = $todaySchedulesList->count();
@endphp

<div id="mrbBackdrop" class="mrb-sidebar-backdrop" onclick="closeMobileSidebar()"></div>

<div class="mrb-shell">
    <!-- Sidebar Kiri Khusus Formulir & Jadwal -->
    <aside id="mrbSidebar" class="mrb-sidebar">
        <div>
            <div class="mrb-sidebar-brand">
                <div class="mrb-brand-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </div>
                <div>
                    <div style="color:#fff;font-weight:700;font-size:14px;line-height:1.25;">Meeting Room<br>Booking</div>
                    <span style="display:inline-block;margin-top:4px;padding:2px 8px;font-size:10px;font-weight:600;border-radius:6px;background:rgba(255,255,255,0.14);color:#FFFFFF;">
                        Portal Pemesanan
                    </span>
                </div>
            </div>

            <nav class="mrb-nav">
                <a href="{{ route('booking.form', ['date' => $scheduleDate]) }}"
                   class="mrb-nav-link {{ request()->routeIs('booking.form') ? 'is-active' : '' }}">
                    <span class="mrb-nav-link-left">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Pesan Ruangan</span>
                    </span>
                </a>

                <a href="{{ route('booking.schedule', ['date' => $scheduleDate]) }}"
                   class="mrb-nav-link {{ request()->routeIs('booking.schedule') ? 'is-active' : '' }}">
                    <span class="mrb-nav-link-left">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Runtunan Jadwal</span>
                    </span>
                    @if ($todaySchedulesCount > 0)
                        <span style="padding:2px 7px;border-radius:999px;font-size:10px;font-weight:700;background:{{ request()->routeIs('booking.schedule') ? '#0F3D6E' : 'rgba(255,255,255,0.2)' }};color:#FFFFFF;">
                            {{ $todaySchedulesCount }}
                        </span>
                    @endif
                </a>
            </nav>
        </div>

        <div class="mrb-sidebar-footer">
            <div style="background:rgba(255,255,255,0.09);border:1px solid rgba(255,255,255,0.14);border-radius:12px;padding:12px;">
                <div style="font-size:11.5px;font-weight:700;color:#FFFFFF;margin-bottom:4px;">
                    Aturan Pemesanan
                </div>
                <div style="font-size:11px;color:#CBD5E1;line-height:1.45;">
                    Booking diproses otomatis oleh sistem (siapa cepat dia dapat). Simpan screenshot jika diterima.
                </div>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="mrb-main-wrap">
        <header class="mrb-topbar">
            <div style="display:flex;align-items:center;gap:12px;flex:1;max-width:520px;">
                <button type="button" id="mrbToggleBtn" class="mrb-toggle-btn" aria-label="Toggle Menu" onclick="toggleMobileSidebar()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div style="width:100%;position:relative;">
                    <svg style="width:16px;height:16px;color:#64748B;position:absolute;left:14px;top:50%;transform:translateY(-50%);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text"
                           id="publicSearchInput"
                           oninput="window.onPublicSearch && window.onPublicSearch(this.value)"
                           placeholder="@yield('search_placeholder', 'Cari ruangan, lokasi, atau fasilitas...')"
                           style="width:100%;padding:8px 16px 8px 38px;border-radius:999px;border:1px solid #E2E8F0;background:#F8FAFC;font-size:13px;color:#0F172A;outline:none;">
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:10px;">
                <div id="mrbNotifWrapper" style="position:relative;">
                    <button type="button"
                            id="mrbNotifBtn"
                            title="Ringkasan jadwal terisi hari ini"
                            style="position:relative;padding:8px;border-radius:10px;background:#F8FAFC;border:1px solid #E2E8F0;color:#475569;cursor:pointer;">
                        <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        @if ($todaySchedulesCount > 0)
                            <span style="position:absolute;top:-4px;right:-4px;min-width:16px;height:16px;padding:0 4px;border-radius:999px;background:#0F3D6E;color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;">
                                {{ $todaySchedulesCount }}
                            </span>
                        @endif
                    </button>

                    <div id="mrbNotifDropdown"
                         style="display:none;position:absolute;right:0;margin-top:8px;width:310px;background:#fff;border-radius:14px;box-shadow:0 12px 30px rgba(15,23,42,0.14);border:1px solid #E2E8F0;padding:12px 0;z-index:50;">
                        <div style="padding:0 16px 8px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-size:12px;font-weight:700;color:#0F172A;">Jadwal Terisi ({{ \Carbon\Carbon::parse($scheduleDate)->format('d/m') }})</span>
                            <span style="font-size:11px;color:#0F3D6E;font-weight:600;">{{ $todaySchedulesCount }} Terbooking</span>
                        </div>
                        <div style="max-height:240px;overflow-y:auto;">
                            @forelse ($todaySchedulesList as $sched)
                                <div style="padding:9px 16px;border-bottom:1px solid #F8FAFC;">
                                    <div style="font-size:12px;font-weight:700;color:#0F172A;">
                                        {{ \Carbon\Carbon::parse($sched->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sched->end_time)->format('H:i') }} • {{ $sched->room->name ?? '-' }}
                                    </div>
                                    <div style="font-size:11px;color:#475569;margin-top:2px;">
                                        {{ $sched->display_requester_name }} ({{ $sched->display_division_name }})
                                    </div>
                                </div>
                            @empty
                                <div style="padding:20px 16px;text-align:center;font-size:12px;color:#64748B;">
                                    Semua ruangan masih kosong pada tanggal ini.
                                </div>
                            @endforelse
                        </div>
                        <div style="padding:8px 16px 2px;border-top:1px solid #F1F5F9;text-align:center;">
                            <a href="{{ route('booking.schedule', ['date' => $scheduleDate]) }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">
                                Buka Runtunan Jadwal →
                            </a>
                        </div>
                    </div>
                </div>

                <div style="font-size:12px;font-weight:500;color:#475569;background:#F1F5F9;padding:6px 12px;border-radius:8px;white-space:nowrap;">
                    {{ now()->translatedFormat('D, d M Y') }}
                </div>
            </div>
        </header>

        <main class="mrb-content">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('mrbSidebar');
        const backdrop = document.getElementById('mrbBackdrop');
        if (sidebar) sidebar.classList.toggle('is-open');
        if (backdrop) backdrop.classList.toggle('is-open');
    }

    function closeMobileSidebar() {
        const sidebar = document.getElementById('mrbSidebar');
        const backdrop = document.getElementById('mrbBackdrop');
        if (sidebar) sidebar.classList.remove('is-open');
        if (backdrop) backdrop.classList.remove('is-open');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const notifBtn = document.getElementById('mrbNotifBtn');
        const notifDropdown = document.getElementById('mrbNotifDropdown');
        const notifWrapper = document.getElementById('mrbNotifWrapper');

        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                notifDropdown.style.display = notifDropdown.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', function (e) {
                if (notifWrapper && !notifWrapper.contains(e.target)) {
                    notifDropdown.style.display = 'none';
                }
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>

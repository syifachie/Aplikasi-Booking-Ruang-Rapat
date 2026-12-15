<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pesan Ruang Meeting - Formulir Booking</title>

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

        /* Shell & Sidebar (matching reference layout) */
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
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            font-family: inherit;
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

        /* Main Area & Topbar */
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
        .mrb-sidebar-backdrop.is-open {
            display: block;
        }

        /* Content Grid */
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
        .slot-btn.is-available:hover {
            background: #EEF4FA;
        }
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

        /* Schedule Section */
        .mrb-schedule-box {
            margin-top: 24px;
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
        .mrb-table th:last-child, .mrb-table td:last-child {
            border-right: none;
        }
        .mrb-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #F1F5F9;
            border-right: 1px solid #E2E8F0;
            vertical-align: top;
        }
        .mrb-table tr:last-child td {
            border-bottom: none;
        }

        /* Modal */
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
            .mrb-sidebar.is-open {
                left: 0;
            }
            .mrb-toggle-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            .mrb-topbar { padding: 0 16px; }
            .mrb-content { padding: 18px 16px 32px; }
            .mrb-main-grid {
                grid-template-columns: 1fr;
            }
            .mrb-form-card {
                position: static;
            }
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
    $chosenDate = old('booking_date', $selectedDate ?? now()->format('Y-m-d'));
    $chosenRoomId = old('room_id', $selectedRoomId ?? ($rooms->first()->id ?? null));
    $oldSlots = old('slots', []);
    if (! is_array($oldSlots)) {
        $oldSlots = [];
    }

    $slotsPayload = $rooms->mapWithKeys(function ($room) {
        $booked = collect($room->bookings ?? [])->map(function ($b) {
            $start = \Carbon\Carbon::parse($b->start_time);
            $end = \Carbon\Carbon::parse($b->end_time);

            return [
                'start_minutes' => ($start->hour * 60) + $start->minute,
                'end_minutes' => ($end->hour * 60) + $end->minute,
                'label' => $start->format('H:i') . ' - ' . $end->format('H:i'),
                'requester_name' => $b->display_requester_name,
                'division_name' => $b->display_division_name,
                'title' => $b->title ?? ($b->purpose ?? 'Rapat'),
            ];
        })->values();

        return [$room->id => $booked];
    });

    $bookingResult = session('booking_result');
    $todaySchedulesCount = ($todaySchedules ?? collect())->count();
@endphp

<div id="mrbBackdrop" class="mrb-sidebar-backdrop" onclick="closeMobileSidebar()"></div>

<div class="mrb-shell">
    <!-- Sidebar Kiri (Layout sesuai referensi) -->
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
                        Formulir Pemesanan
                    </span>
                </div>
            </div>

            <nav class="mrb-nav">
                <a href="#section-pesan-ruangan"
                   id="nav-pesan"
                   onclick="setActiveNav('nav-pesan')"
                   class="mrb-nav-link is-active">
                    <span class="mrb-nav-link-left">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Pesan Ruangan</span>
                    </span>
                </a>

                <a href="#section-jadwal-jam"
                   id="nav-jadwal"
                   onclick="setActiveNav('nav-jadwal')"
                   class="mrb-nav-link">
                    <span class="mrb-nav-link-left">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Runtunan Jadwal</span>
                    </span>
                    @if ($todaySchedulesCount > 0)
                        <span style="padding:2px 7px;border-radius:999px;font-size:10px;font-weight:700;background:rgba(255,255,255,0.2);color:#FFFFFF;">
                            {{ $todaySchedulesCount }}
                        </span>
                    @endif
                </a>

                <button type="button"
                        id="nav-fokus-form"
                        onclick="focusBookingForm()"
                        class="mrb-nav-link">
                    <span class="mrb-nav-link-left">
                        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                        <span>Isi Formulir Cepat</span>
                    </span>
                </button>

                @auth
                    @if ((Auth::user()->role ?? null) === 'admin')
                        <a href="{{ route('dashboard') }}" class="mrb-nav-link">
                            <span class="mrb-nav-link-left">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                <span>Dashboard Admin</span>
                            </span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="mrb-nav-link">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            <span>Login Admin</span>
                        </span>
                    </a>
                @endauth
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
        <!-- Topbar Putih -->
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
                           id="roomSearchInput"
                           oninput="filterRoomsLive(this.value)"
                           placeholder="Cari ruangan, lokasi, atau fasilitas..."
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
                            <span style="font-size:12px;font-weight:700;color:#0F172A;">Jadwal Terisi ({{ \Carbon\Carbon::parse($chosenDate)->format('d/m') }})</span>
                            <span style="font-size:11px;color:#0F3D6E;font-weight:600;">{{ $todaySchedulesCount }} Terbooking</span>
                        </div>
                        <div style="max-height:240px;overflow-y:auto;">
                            @forelse ($todaySchedules ?? collect() as $sched)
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
                            <a href="#section-jadwal-jam" onclick="document.getElementById('mrbNotifDropdown').style.display='none'; setActiveNav('nav-jadwal');" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">
                                Lihat Runtunan Jadwal →
                            </a>
                        </div>
                    </div>
                </div>

                <div style="font-size:12px;font-weight:500;color:#475569;background:#F1F5F9;padding:6px 12px;border-radius:8px;white-space:nowrap;">
                    {{ now()->translatedFormat('D, d M Y') }}
                </div>
            </div>
        </header>

        <!-- Isi Halaman -->
        <main class="mrb-content">
            <!-- Header Judul -->
            <div id="section-pesan-ruangan" class="mrb-page-head">
                <div>
                    <h1 style="margin:0;font-size:24px;font-weight:700;color:#0F172A;">
                        Pesan Ruang Meeting
                    </h1>
                    <p style="margin:4px 0 0;font-size:13px;color:#64748B;">
                        Pilih ruang meeting, cek slot jam kosong pada tanggal terpilih, isi nama &amp; divisi, lalu kirim pemesanan.
                    </p>
                </div>

                <a href="#section-jadwal-jam"
                   onclick="setActiveNav('nav-jadwal')"
                   style="display:inline-flex;align-items:center;gap:6px;padding:9px 15px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#0F172A;font-size:13px;font-weight:600;text-decoration:none;">
                    Runtunan Jadwal Jam
                </a>
            </div>

            @if ($errors->any())
                <div style="margin-bottom:18px;border-radius:12px;border:1px solid #FECDD3;background:#FFF1F2;padding:12px 16px;font-size:13px;color:#9F1239;">
                    <ul style="margin:0;padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Grid Utama: Kartu Ruangan (Kiri) + Formulir Booking (Kanan) -->
            <div class="mrb-main-grid">
                <!-- Kiri: Katalog Ruangan -->
                <div class="mrb-rooms-grid" id="roomsGrid">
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
                            $searchKeywords = strtolower(trim(($room->name ?? '') . ' ' . ($room->location ?? '') . ' ' . ($room->facilities ?? '')));
                        @endphp

                        <div data-room-card="{{ $room->id }}"
                             data-search-text="{{ $searchKeywords }}"
                             class="mrb-card"
                             style="border:1.5px solid {{ $isSelected ? '#0F3D6E' : '#E2E8F0' }};overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;">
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
                                        <div style="height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#64748B;font-size:12px;gap:4px;">
                                            <svg style="width:28px;height:28px;color:#94A3B8;" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18" />
                                            </svg>
                                            <span>Belum ada foto ruangan</span>
                                        </div>
                                    @endif
                                </div>

                                <div style="padding:14px 16px;">
                                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;">
                                        <div>
                                            <div style="font-size:15px;font-weight:700;color:#0F172A;">{{ $room->name }}</div>
                                            <div style="font-size:12px;color:#64748B;">{{ $room->location ?? 'Lokasi belum diatur' }}</div>
                                        </div>
                                        <span style="padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;background:#EEF4FA;color:#0F3D6E;white-space:nowrap;">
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
                                            <div style="font-size:11px;color:#9F1239;background:#FFF1F2;border-radius:7px;padding:4px 8px;margin-top:4px;display:flex;justify-content:space-between;gap:6px;">
                                                <span style="font-weight:700;white-space:nowrap;">
                                                    {{ \Carbon\Carbon::parse($bItem->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($bItem->end_time)->format('H:i') }}
                                                </span>
                                                <span style="color:#334155;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                    {{ $bItem->display_requester_name }} ({{ $bItem->display_division_name }})
                                                </span>
                                            </div>
                                        @empty
                                            <div style="font-size:11px;color:#047857;font-weight:500;">Kosong sepanjang hari</div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <div style="padding:0 16px 16px;">
                                <button type="button"
                                        onclick="selectRoomInForm({{ $room->id }})"
                                        style="width:100%;padding:9px 12px;border-radius:10px;border:1px solid #0F3D6E;background:{{ $isSelected ? '#0F3D6E' : '#FFFFFF' }};color:{{ $isSelected ? '#FFFFFF' : '#0F3D6E' }};font-size:12.5px;font-weight:600;cursor:pointer;font-family:inherit;">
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

                <!-- Kanan: Formulir Detail Pemesanan & Slot Jam -->
                <div class="mrb-form-card" id="bookingFormCard">
                    <h2 style="margin:0 0 14px;font-size:16px;font-weight:700;color:#0F172A;">
                        Detail Pemesanan &amp; Slot Jam
                    </h2>

                    <form id="publicBookingForm" method="POST" action="{{ route('booking.submit') }}" style="display:flex;flex-direction:column;gap:13px;">
                        @csrf

                        <div>
                            <label for="requester_name" class="mrb-label">
                                Nama Pemesan <span style="color:#E11D48;">*</span>
                            </label>
                            <input id="requester_name" type="text" name="requester_name" value="{{ old('requester_name') }}" required
                                   placeholder="Masukkan nama lengkap Anda"
                                   class="mrb-input">
                        </div>

                        <div>
                            <label for="division_id" class="mrb-label">
                                Divisi <span style="color:#E11D48;">*</span>
                            </label>
                            <select id="division_id" name="division_id" required class="mrb-input">
                                <option value="">-- Pilih Divisi --</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->id }}" {{ (string) old('division_id') === (string) $division->id ? 'selected' : '' }}>
                                        {{ $division->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="room_id" class="mrb-label">
                                Ruang Meeting <span style="color:#E11D48;">*</span>
                            </label>
                            <select id="room_id" name="room_id" required onchange="onRoomChange()" class="mrb-input">
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}" {{ (string) $chosenRoomId === (string) $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} ({{ $room->capacity }} Orang)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="booking_date" class="mrb-label">
                                Tanggal Meeting <span style="color:#E11D48;">*</span>
                            </label>
                            <input id="booking_date" type="date" name="booking_date" value="{{ $chosenDate }}" required
                                   onchange="reloadSlotsForDate(this.value)"
                                   class="mrb-input">
                        </div>

                        <!-- Panel Slot Jam yang Sudah Disediakan -->
                        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:12px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;">
                                <span style="font-size:12px;font-weight:700;color:#0F3D6E;">
                                    Slot Jam (08:00 - 17:00) <span style="color:#E11D48;">*</span>
                                </span>
                                <span style="font-size:10.5px;color:#64748B;">
                                    Klik slot kosong untuk isi jam
                                </span>
                            </div>

                            <div id="slotGrid" class="mrb-slot-grid"></div>
                            <div id="selectedSlotsInputs"></div>

                            <div id="selectedSlotSummary" style="margin-top:8px;padding:7px 10px;border-radius:8px;background:#FFFFFF;border:1px solid #E2E8F0;font-size:11.5px;color:#475569;">
                                Belum ada jam dipilih.
                            </div>

                            <div style="display:flex;align-items:center;gap:12px;margin-top:8px;font-size:10.5px;color:#475569;">
                                <span style="display:inline-flex;align-items:center;gap:4px;">
                                    <span style="width:8px;height:8px;border-radius:999px;background:#0F3D6E;display:inline-block;"></span>
                                    Kosong (bisa dipilih)
                                </span>
                                <span style="display:inline-flex;align-items:center;gap:4px;">
                                    <span style="width:8px;height:8px;border-radius:999px;background:#CBD5E1;display:inline-block;"></span>
                                    Terpakai (diblokir)
                                </span>
                            </div>
                        </div>

                        <div>
                            <label for="purpose" class="mrb-label">
                                Keperluan / Agenda Meeting
                            </label>
                            <input id="purpose" type="text" name="purpose" value="{{ old('purpose') }}"
                                   placeholder="Contoh: Rapat koordinasi proyek mingguan"
                                   class="mrb-input">
                        </div>

                        <button id="submitBookingBtn"
                                type="submit"
                                style="margin-top:4px;width:100%;padding:11px 16px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;">
                            Ajukan Booking Ruangan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Runtunan Jadwal Jam Ruangan -->
            <section id="section-jadwal-jam" class="mrb-schedule-box">
                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;">
                    <div>
                        <h2 style="margin:0;font-size:16px;font-weight:700;color:#0F172A;">
                            Runtunan Jadwal Jam Ruangan ({{ \Carbon\Carbon::parse($chosenDate)->translatedFormat('d F Y') }})
                        </h2>
                        <p style="margin:3px 0 0;font-size:12px;color:#64748B;">
                            Urutan jam booking setiap ruangan. Klik slot <strong>Tersedia</strong> untuk langsung memilih ruangan &amp; jam pada formulir.
                        </p>
                    </div>
                    <div style="display:flex;align-items:center;gap:12px;font-size:11px;font-weight:600;color:#475569;">
                        <span style="display:inline-flex;align-items:center;gap:5px;">
                            <span style="width:8px;height:8px;border-radius:999px;background:#10B981;display:inline-block;"></span> Tersedia
                        </span>
                        <span style="display:inline-flex;align-items:center;gap:5px;">
                            <span style="width:8px;height:8px;border-radius:999px;background:#E11D48;display:inline-block;"></span> Terpakai
                        </span>
                    </div>
                </div>

                @if ($rooms->isNotEmpty())
                    <div class="mrb-table-wrap">
                        <table class="mrb-table">
                            <thead>
                                <tr>
                                    <th style="width:130px;white-space:nowrap;">Runtunan Jam</th>
                                    @foreach ($rooms as $room)
                                        <th style="min-width:190px;">
                                            <div style="color:#0F172A;">{{ $room->name }}</div>
                                            <div style="font-size:10.5px;font-weight:500;color:#64748B;">{{ $room->capacity }} Orang • {{ $room->location ?? '-' }}</div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timeSlots as $slotStart => $slotEnd)
                                    @php
                                        $slotStartCarbon = \Carbon\Carbon::parse($chosenDate . ' ' . $slotStart);
                                        $slotEndCarbon = \Carbon\Carbon::parse($chosenDate . ' ' . $slotEnd);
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
                                            @endphp
                                            <td>
                                                @if ($occupant)
                                                    <div style="background:#FFF1F2;border:1px solid #FECDD3;border-radius:8px;padding:6px 8px;">
                                                        <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                                                            <span style="font-size:10px;font-weight:700;color:#BE123C;">Terpakai</span>
                                                            <span style="font-size:10px;font-weight:600;background:#FFE4E6;color:#9F1239;padding:1px 6px;border-radius:999px;">
                                                                {{ $occupant->display_division_name }}
                                                            </span>
                                                        </div>
                                                        <div style="font-weight:700;color:#0F172A;margin-top:2px;">{{ $occupant->display_requester_name }}</div>
                                                        <div style="font-size:10.5px;color:#475569;">{{ $occupant->title ?? 'Rapat' }}</div>
                                                    </div>
                                                @else
                                                    <button type="button"
                                                            onclick="quickPickRoomAndSlot({{ $room->id }}, '{{ $slotStart }}')"
                                                            style="width:100%;text-align:left;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:8px;padding:6px 8px;cursor:pointer;font-family:inherit;">
                                                        <div style="font-size:10.5px;font-weight:700;color:#047857;">Tersedia</div>
                                                        <div style="font-size:10px;color:#059669;">Pilih jam ini</div>
                                                    </button>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </main>
    </div>
</div>

<!-- POP-UP MODAL NOTIFIKASI HASIL BOOKING -->
@if (!empty($bookingResult))
    <div id="bookingResultModal" class="mrb-modal-backdrop" role="dialog" aria-modal="true">
        <div class="mrb-modal-card">
            @if (($bookingResult['type'] ?? '') === 'approved')
                <div style="background:#0F3D6E;padding:18px 22px;color:#FFFFFF;display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:10px;background:#10B981;color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#6EE7B7;">
                            Booking Diterima Otomatis
                        </div>
                        <h3 style="margin:2px 0 0;font-size:17px;font-weight:700;">
                            Ruang Rapat Berhasil Dibooking!
                        </h3>
                    </div>
                </div>

                <div style="padding:20px 22px;display:flex;flex-direction:column;gap:14px;">
                    <div style="border-radius:12px;border:2px solid #F59E0B;background:#FFFBEB;padding:12px 14px;font-size:12px;color:#78350F;line-height:1.5;">
                        <strong>SILAKAN SCREENSHOT POP-UP INI!</strong><br>
                        Simpan tangkapan layar bukti booking berikut sebagai bukti resmi pemakaian ruang rapat Anda.
                    </div>

                    <div style="border-radius:12px;border:1px solid #E2E8F0;background:#F8FAFC;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:8px;border-bottom:1px solid #E2E8F0;">
                            <span style="color:#64748B;font-weight:600;">Kode Booking</span>
                            <span style="padding:3px 10px;border-radius:8px;background:#0F3D6E;color:#FFFFFF;font-weight:700;">{{ $bookingResult['booking_code'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Nama Pemesan</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['requester_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Divisi</span>
                            <strong style="color:#0F3D6E;text-align:right;">{{ $bookingResult['division_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Ruangan</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['room_name'] }} ({{ $bookingResult['room_location'] }})</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Tanggal</span>
                            <strong style="color:#0F172A;text-align:right;">{{ $bookingResult['date_formatted'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Jam Pemakaian</span>
                            <strong style="color:#047857;text-align:right;">{{ $bookingResult['time_range'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#64748B;">Keperluan</span>
                            <span style="color:#334155;text-align:right;">{{ $bookingResult['purpose'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;padding-top:6px;border-top:1px solid #E2E8F0;font-size:11px;color:#64748B;">
                            <span>Waktu Diterima</span>
                            <span>{{ $bookingResult['submitted_at'] }}</span>
                        </div>
                    </div>

                    <div class="no-print" style="display:flex;justify-content:flex-end;gap:10px;">
                        <button type="button" onclick="window.print()"
                                style="padding:9px 14px;border-radius:10px;border:1px solid #CBD5E1;background:#FFFFFF;color:#334155;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;">
                            Cetak Bukti
                        </button>
                        <button type="button" onclick="closeBookingModal()"
                                style="padding:9px 16px;border-radius:10px;border:none;background:#0F3D6E;color:#FFFFFF;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;">
                            Sudah Saya Screenshot (Tutup)
                        </button>
                    </div>
                </div>
            @else
                <div style="background:#BE123C;padding:18px 22px;color:#FFFFFF;display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.2);color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div>
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#FFE4E6;">
                            Booking Ditolak Otomatis
                        </div>
                        <h3 style="margin:2px 0 0;font-size:17px;font-weight:700;">
                            Maaf, Ruangan Sudah Terisi!
                        </h3>
                    </div>
                </div>

                <div style="padding:20px 22px;display:flex;flex-direction:column;gap:14px;">
                    <p style="margin:0;font-size:13px;color:#334155;line-height:1.5;">
                        {{ $bookingResult['message'] }}
                    </p>

                    <div style="border-radius:12px;border:1px solid #FECDD3;background:#FFF1F2;padding:14px;display:flex;flex-direction:column;gap:8px;font-size:12px;">
                        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9F1239;padding-bottom:6px;border-bottom:1px solid #FECDD3;">
                            Sedang Dipakai Oleh:
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Nama Pemakai</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['holder_name'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Divisi</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['holder_division'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Ruangan &amp; Jam</span>
                            <strong style="color:#0F172A;">{{ $bookingResult['room_name'] }} • {{ $bookingResult['holder_time'] }}</strong>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:12px;">
                            <span style="color:#9F1239;">Keperluan</span>
                            <span style="color:#334155;">{{ $bookingResult['holder_purpose'] }}</span>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end;">
                        <button type="button" onclick="closeBookingModal()"
                                style="padding:9px 16px;border-radius:10px;border:none;background:#BE123C;color:#FFFFFF;font-size:12px;font-weight:700;cursor:pointer;font-family:inherit;">
                            Pilih Jam / Ruangan Lain
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endif

<script>
    window.roomBookedSlots = @json($slotsPayload);
    window.predefinedSlots = @json($timeSlots);
    window.selectedSlots = @json($oldSlots);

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

    function setActiveNav(activeId) {
        document.querySelectorAll('.mrb-nav-link').forEach(function (el) {
            el.classList.remove('is-active');
        });
        const target = document.getElementById(activeId);
        if (target) target.classList.add('is-active');
        closeMobileSidebar();
    }

    function focusBookingForm() {
        setActiveNav('nav-fokus-form');
        const formCard = document.getElementById('bookingFormCard');
        if (formCard) {
            formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        const nameInput = document.getElementById('requester_name');
        if (nameInput) nameInput.focus();
    }

    function filterRoomsLive(keyword) {
        const q = String(keyword || '').toLowerCase().trim();
        document.querySelectorAll('[data-room-card]').forEach(function (card) {
            const text = card.getAttribute('data-search-text') || '';
            card.style.display = (!q || text.indexOf(q) !== -1) ? 'flex' : 'none';
        });
    }

    function timeToMinutes(hhmm) {
        const parts = String(hhmm).split(':');
        return (parseInt(parts[0], 10) * 60) + parseInt(parts[1], 10);
    }

    function getBookedInfoForSlot(roomId, slotStart, slotEnd) {
        const bookedList = (window.roomBookedSlots && window.roomBookedSlots[String(roomId)]) || [];
        const sMin = timeToMinutes(slotStart);
        const eMin = timeToMinutes(slotEnd);

        return bookedList.find(function (b) {
            return sMin < b.end_minutes && eMin > b.start_minutes;
        }) || null;
    }

    function isSlotTaken(roomId, slotStart, slotEnd) {
        return getBookedInfoForSlot(roomId, slotStart, slotEnd) !== null;
    }

    function syncHiddenSlotInputs() {
        const inputsWrap = document.getElementById('selectedSlotsInputs');
        const summaryEl = document.getElementById('selectedSlotSummary');
        if (!inputsWrap || !summaryEl) return;

        inputsWrap.innerHTML = '';
        window.selectedSlots.sort();

        window.selectedSlots.forEach(function (s) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'slots[]';
            input.value = s;
            inputsWrap.appendChild(input);
        });

        if (window.selectedSlots.length === 0) {
            summaryEl.innerHTML = 'Belum ada jam dipilih. Klik slot kosong di atas.';
            summaryEl.style.background = '#FFFFFF';
            summaryEl.style.borderColor = '#E2E8F0';
            summaryEl.style.color = '#475569';
        } else {
            const firstStart = window.selectedSlots[0];
            const lastStart = window.selectedSlots[window.selectedSlots.length - 1];
            const lastEnd = window.predefinedSlots[lastStart];
            summaryEl.innerHTML = 'Jam dipilih: <strong style="color:#0F3D6E;">' + firstStart + ' - ' + lastEnd + ' WIB</strong> (' + window.selectedSlots.length + ' jam)';
            summaryEl.style.background = '#EEF4FA';
            summaryEl.style.borderColor = '#CBD5E1';
            summaryEl.style.color = '#0F172A';
        }
    }

    function toggleSlotSelection(roomId, slotStart) {
        const slotKeys = Object.keys(window.predefinedSlots);
        const clickedIndex = slotKeys.indexOf(slotStart);
        if (clickedIndex === -1) return;

        if (window.selectedSlots.length === 0) {
            window.selectedSlots = [slotStart];
        } else if (window.selectedSlots.includes(slotStart)) {
            if (window.selectedSlots.length === 1) {
                window.selectedSlots = [];
            } else if (slotStart === window.selectedSlots[0]) {
                window.selectedSlots.shift();
            } else if (slotStart === window.selectedSlots[window.selectedSlots.length - 1]) {
                window.selectedSlots.pop();
            } else {
                window.selectedSlots = [slotStart];
            }
        } else {
            const firstIdx = slotKeys.indexOf(window.selectedSlots[0]);
            const lastIdx = slotKeys.indexOf(window.selectedSlots[window.selectedSlots.length - 1]);

            if (clickedIndex === lastIdx + 1 || clickedIndex === firstIdx - 1) {
                window.selectedSlots.push(slotStart);
                window.selectedSlots.sort();
            } else if (clickedIndex > lastIdx) {
                let allFree = true;
                for (let i = firstIdx; i <= clickedIndex; i++) {
                    const k = slotKeys[i];
                    if (isSlotTaken(roomId, k, window.predefinedSlots[k])) {
                        allFree = false;
                        break;
                    }
                }
                if (allFree) {
                    window.selectedSlots = slotKeys.slice(firstIdx, clickedIndex + 1);
                } else {
                    window.selectedSlots = [slotStart];
                }
            } else {
                window.selectedSlots = [slotStart];
            }
        }

        renderTimeSlots(roomId);
    }

    function renderTimeSlots(roomId) {
        const container = document.getElementById('slotGrid');
        if (!container) return;

        window.selectedSlots = window.selectedSlots.filter(function (s) {
            const e = window.predefinedSlots[s];
            return e && !isSlotTaken(roomId, s, e);
        });

        container.innerHTML = '';

        Object.entries(window.predefinedSlots).forEach(function ([startStr, endStr]) {
            const takenInfo = getBookedInfoForSlot(roomId, startStr, endStr);
            const isTaken = takenInfo !== null;
            const isSelected = window.selectedSlots.includes(startStr);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.disabled = isTaken;
            btn.className = 'slot-btn ' + (isTaken ? 'is-taken' : (isSelected ? 'is-selected' : 'is-available'));

            const timeSpan = document.createElement('span');
            timeSpan.textContent = startStr + '-' + endStr;
            btn.appendChild(timeSpan);

            const subSpan = document.createElement('span');
            subSpan.className = 'slot-sub';
            if (isTaken) {
                subSpan.textContent = takenInfo.requester_name;
                subSpan.style.color = '#BE123C';
                btn.title = 'Diblokir — Dipakai oleh ' + takenInfo.requester_name + ' (' + takenInfo.division_name + ')';
            } else {
                subSpan.textContent = isSelected ? 'Dipilih' : 'Kosong';
                subSpan.style.color = isSelected ? '#CBD5E1' : '#64748B';
                btn.title = 'Klik untuk memilih slot ' + startStr + ' - ' + endStr;
                btn.addEventListener('click', function () {
                    toggleSlotSelection(roomId, startStr);
                });
            }
            btn.appendChild(subSpan);

            container.appendChild(btn);
        });

        syncHiddenSlotInputs();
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
        window.selectedSlots = [];
        highlightSelectedRoom(roomId);
    }

    function onRoomChange() {
        const select = document.getElementById('room_id');
        if (select) {
            window.selectedSlots = [];
            highlightSelectedRoom(select.value);
        }
    }

    function quickPickRoomAndSlot(roomId, slotStart) {
        const select = document.getElementById('room_id');
        if (select) {
            select.value = String(roomId);
        }
        window.selectedSlots = [slotStart];
        highlightSelectedRoom(roomId);
        setActiveNav('nav-pesan');

        const formCard = document.getElementById('bookingFormCard');
        if (formCard) {
            formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        const nameInput = document.getElementById('requester_name');
        if (nameInput && !nameInput.value) {
            nameInput.focus();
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

    function closeBookingModal() {
        const modal = document.getElementById('bookingResultModal');
        if (modal) modal.style.display = 'none';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('room_id');
        if (select && select.value) {
            renderTimeSlots(select.value);
        }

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

        const form = document.getElementById('publicBookingForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (window.selectedSlots.length === 0) {
                    e.preventDefault();
                    alert('Silakan pilih minimal 1 slot jam yang tersedia terlebih dahulu.');
                    return false;
                }
                const submitBtn = document.getElementById('submitBookingBtn');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Memproses Booking...';
                }
            });
        }
    });
</script>
</body>
</html>

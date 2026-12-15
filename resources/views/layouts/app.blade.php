<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admin Panel - Booking Ruang Rapat') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
        }
        svg {
            display: inline-block;
            vertical-align: middle;
            flex-shrink: 0;
        }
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

        @media (max-width: 1023px) {
            .mrb-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -260px;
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
        }
    </style>
</head>
<body>
    @php
        $currentUser = Auth::user();
        $unreadQuery = \App\Models\Booking::with(['room', 'division', 'user'])
            ->where('is_read_by_admin', false);

        $notifCount = (clone $unreadQuery)->count();
        $incomingNotifications = (clone $unreadQuery)->latest()->take(6)->get();
        $searchUrl = route('admin.bookings.history');
    @endphp

    <div class="mrb-shell">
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
                            Admin Panel
                        </span>
                    </div>
                </div>

                <nav class="mrb-nav">
                    <a href="{{ route('dashboard') }}"
                       class="mrb-nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                            </svg>
                            <span>Dashboard</span>
                        </span>
                    </a>

                    <a href="{{ route('admin.bookings.history') }}"
                       class="mrb-nav-link {{ request()->routeIs('admin.bookings.history') || request()->routeIs('bookings.show') ? 'is-active' : '' }}">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <span>Pesan &amp; Riwayat</span>
                        </span>
                        @if ($notifCount > 0)
                            <span style="padding:2px 7px;border-radius:999px;font-size:10.5px;font-weight:700;background:{{ request()->routeIs('admin.bookings.history') ? '#0F3D6E' : '#FFFFFF' }};color:{{ request()->routeIs('admin.bookings.history') ? '#FFFFFF' : '#0F3D6E' }};">
                                {{ $notifCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('rooms.index') }}"
                       class="mrb-nav-link {{ request()->routeIs('rooms.*') ? 'is-active' : '' }}">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" />
                            </svg>
                            <span>Manajemen Ruangan</span>
                        </span>
                    </a>

                    <a href="{{ route('divisions.index') }}"
                       class="mrb-nav-link {{ request()->routeIs('divisions.*') ? 'is-active' : '' }}">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                            <span>Manajemen Divisi</span>
                        </span>
                    </a>

                    <a href="{{ route('booking.form') }}"
                       class="mrb-nav-link">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            <span>Formulir Booking</span>
                        </span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="mrb-nav-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                        <span class="mrb-nav-link-left">
                            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Pengaturan</span>
                        </span>
                    </a>
                </nav>
            </div>

            <div class="mrb-sidebar-footer">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                    <div style="width:36px;height:36px;border-radius:999px;background:#FFFFFF;color:#0F3D6E;font-weight:700;font-size:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;text-transform:uppercase;">
                        {{ substr($currentUser->name ?? 'AD', 0, 2) }}
                    </div>
                    <div style="min-width:0;">
                        <div style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $currentUser->name ?? 'Administrator' }}</div>
                        <div style="font-size:11px;color:#CBD5E1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $currentUser->email ?? '' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="width:100%;display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:8px;background:rgba(255,255,255,0.1);border:none;color:#FFFFFF;font-size:12px;font-weight:500;cursor:pointer;">
                        <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="mrb-main-wrap">
            <header class="mrb-topbar">
                <div style="display:flex;align-items:center;gap:12px;flex:1;max-width:520px;">
                    <button type="button" id="mrbToggleBtn" class="mrb-toggle-btn" aria-label="Toggle Menu">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <form method="GET" action="{{ $searchUrl }}" style="width:100%;position:relative;">
                        <svg style="width:16px;height:16px;color:#64748B;position:absolute;left:14px;top:50%;transform:translateY(-50%);" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama pemesan, divisi, ruangan, atau kode..."
                               style="width:100%;padding:8px 16px 8px 38px;border-radius:999px;border:1px solid #E2E8F0;background:#F8FAFC;font-size:13px;color:#0F172A;outline:none;">
                    </form>
                </div>

                <div style="display:flex;align-items:center;gap:12px;">
                    <div id="mrbNotifWrapper" style="position:relative;">
                        <button type="button" id="mrbNotifBtn" aria-expanded="false" style="position:relative;padding:8px;border-radius:10px;background:#F8FAFC;border:1px solid #E2E8F0;color:#475569;cursor:pointer;">
                            <svg style="width:18px;height:18px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                            @if ($notifCount > 0)
                                <span style="position:absolute;top:-4px;right:-4px;min-width:16px;height:16px;padding:0 4px;border-radius:999px;background:#DC2626;color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;">
                                    {{ $notifCount }}
                                </span>
                            @endif
                        </button>

                        <div id="mrbNotifDropdown"
                             style="display:none;position:absolute;right:0;margin-top:8px;width:340px;background:#fff;border-radius:16px;box-shadow:0 12px 30px rgba(15,23,42,0.14);border:1px solid #E2E8F0;padding:12px 0;z-index:50;">
                            <div style="padding:0 16px 8px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                                <span style="font-size:12px;font-weight:700;color:#0F172A;">Pesan Booking Masuk</span>
                                <span style="font-size:11px;color:#0F3D6E;font-weight:600;">
                                    {{ $notifCount }} Belum Dibaca
                                </span>
                            </div>
                            <div style="max-height:260px;overflow-y:auto;">
                                @forelse ($incomingNotifications as $notif)
                                    @php
                                        $formattedTime = $notif->start_time
                                            ? \Carbon\Carbon::parse($notif->start_time)->format('d M Y, H:i')
                                            : '-';
                                        $stText = $notif->status === 'approved' ? 'Diterima Sistem' : ($notif->status === 'rejected' ? 'Ditolak Sistem' : ucfirst($notif->status));
                                    @endphp
                                    <a href="{{ route('bookings.show', $notif) }}" style="display:block;padding:10px 16px;border-bottom:1px solid #F8FAFC;text-decoration:none;">
                                        <div style="display:flex;justify-content:space-between;gap:6px;align-items:center;">
                                            <span style="font-size:12px;font-weight:700;color:#0F172A;">
                                                {{ $notif->display_requester_name }} ({{ $notif->display_division_name }})
                                            </span>
                                            <span style="font-size:10px;font-weight:700;color:{{ $notif->status === 'approved' ? '#047857' : '#BE123C' }};">
                                                {{ $stText }}
                                            </span>
                                        </div>
                                        <div style="font-size:11px;color:#475569;margin-top:2px;">
                                            {{ $notif->room->name ?? 'Ruangan' }} • {{ $notif->title ?? 'Rapat' }}
                                        </div>
                                        <div style="font-size:10px;color:#0F3D6E;font-weight:600;margin-top:2px;">
                                            {{ $formattedTime }}
                                        </div>
                                    </a>
                                @empty
                                    <div style="padding:24px 16px;text-align:center;font-size:12px;color:#64748B;">
                                        Semua pesan booking sudah dibaca.
                                    </div>
                                @endforelse
                            </div>
                            <div style="padding:8px 16px 2px;border-top:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                                <a href="{{ route('admin.bookings.history') }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">
                                    Lihat Semua →
                                </a>
                                @if ($notifCount > 0)
                                    <form method="POST" action="{{ route('admin.bookings.mark-read') }}" style="margin:0;">
                                        @csrf
                                        <button type="submit" style="background:none;border:none;font-size:11px;font-weight:600;color:#475569;cursor:pointer;padding:0;">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div style="font-size:12px;font-weight:500;color:#475569;background:#F1F5F9;padding:6px 12px;border-radius:8px;white-space:nowrap;">
                        {{ now()->translatedFormat('D, d M Y') }}
                    </div>
                </div>
            </header>

            <main class="mrb-content">
                @if (session('status'))
                    <div style="margin-bottom:20px;border-radius:12px;background:#EEF4FA;border:1px solid #CBD5E1;padding:12px 16px;font-size:13px;color:#0F3D6E;font-weight:600;">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="margin-bottom:20px;border-radius:12px;background:#FFF1F2;border:1px solid #FECDD3;padding:12px 16px;font-size:13px;color:#9F1239;font-weight:600;">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        (function () {
            const notifBtn = document.getElementById('mrbNotifBtn');
            const notifDropdown = document.getElementById('mrbNotifDropdown');
            const notifWrapper = document.getElementById('mrbNotifWrapper');
            const toggleBtn = document.getElementById('mrbToggleBtn');
            const sidebar = document.getElementById('mrbSidebar');

            if (notifBtn && notifDropdown) {
                notifBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = notifDropdown.style.display === 'block';
                    notifDropdown.style.display = isOpen ? 'none' : 'block';
                    notifBtn.setAttribute('aria-expanded', String(!isOpen));
                });

                document.addEventListener('click', function (e) {
                    if (notifWrapper && !notifWrapper.contains(e.target)) {
                        notifDropdown.style.display = 'none';
                        notifBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    sidebar.classList.toggle('is-open');
                });
            }
        })();
    </script>
</body>
</html>

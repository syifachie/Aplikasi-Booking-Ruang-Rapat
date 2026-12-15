<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Meeting Room Booking') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        $isAdmin = $currentUser && ($currentUser->role === 'admin');
        $pendingQuery = \App\Models\Booking::with(['user', 'room'])
            ->where('status', 'pending');

        if (! $isAdmin && $currentUser) {
            $pendingQuery->where('user_id', $currentUser->id);
        }

        $notifCount = (clone $pendingQuery)->count();
        $pendingNotifications = (clone $pendingQuery)->latest()->take(5)->get();
        $searchUrl = ($isAdmin && Route::has('admin.bookings.history'))
            ? route('admin.bookings.history')
            : (Route::has('bookings.index') ? route('bookings.index') : route('dashboard'));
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
                            {{ $isAdmin ? 'Admin Panel' : 'User Panel' }}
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

                    @if (! $isAdmin && Route::has('bookings.create'))
                        <a href="{{ route('bookings.create') }}"
                           class="mrb-nav-link {{ request()->routeIs('bookings.create') ? 'is-active' : '' }}">
                            <span class="mrb-nav-link-left">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Pesan Ruangan</span>
                            </span>
                        </a>
                    @endif

                    @if (! $isAdmin && Route::has('bookings.index'))
                        <a href="{{ route('bookings.index') }}"
                           class="mrb-nav-link {{ request()->routeIs('bookings.index') ? 'is-active' : '' }}">
                            <span class="mrb-nav-link-left">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                                <span>Booking Saya</span>
                            </span>
                        </a>
                    @endif

                    @if ($isAdmin && Route::has('rooms.index'))
                        <a href="{{ route('rooms.index') }}"
                           class="mrb-nav-link {{ request()->routeIs('rooms.*') ? 'is-active' : '' }}">
                            <span class="mrb-nav-link-left">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" />
                                </svg>
                                <span>Manajemen Ruangan</span>
                            </span>
                        </a>
                    @endif

                    @if ($isAdmin && Route::has('admin.bookings.history'))
                        <a href="{{ route('admin.bookings.history') }}"
                           class="mrb-nav-link {{ request()->routeIs('admin.bookings.history') ? 'is-active' : '' }}">
                            <span class="mrb-nav-link-left">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Riwayat & Laporan</span>
                            </span>
                        </a>
                    @endif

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
                        {{ substr($currentUser->name ?? 'US', 0, 2) }}
                    </div>
                    <div style="min-width:0;">
                        <div style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $currentUser->name ?? 'Pengguna' }}</div>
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
                               placeholder="Cari ruangan atau pemesanan..."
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
                                <span style="position:absolute;top:-4px;right:-4px;min-width:16px;height:16px;padding:0 4px;border-radius:999px;background:#0F3D6E;color:#fff;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;">
                                    {{ $notifCount }}
                                </span>
                            @endif
                        </button>

                        <div id="mrbNotifDropdown"
                             style="display:none;position:absolute;right:0;margin-top:8px;width:320px;background:#fff;border-radius:16px;box-shadow:0 12px 30px rgba(15,23,42,0.14);border:1px solid #E2E8F0;padding:12px 0;z-index:50;">
                            <div style="padding:0 16px 8px;border-bottom:1px solid #F1F5F9;display:flex;align-items:center;justify-content:space-between;">
                                <span style="font-size:12px;font-weight:700;color:#0F172A;">Notifikasi Pemesanan</span>
                                <span style="font-size:11px;color:#0F3D6E;font-weight:600;">
                                    {{ $notifCount }} Menunggu
                                </span>
                            </div>
                            <div style="max-height:250px;overflow-y:auto;">
                                @forelse ($pendingNotifications as $notif)
                                    @php
                                        $rawTime = $notif->start_time ?? ($notif->booking_date ?? $notif->created_at);
                                        $formattedTime = $rawTime ? \Carbon\Carbon::parse($rawTime)->format('d M Y, H:i') : '-';
                                    @endphp
                                    <div style="display:block;padding:10px 16px;border-bottom:1px solid #F8FAFC;">
                                        <div style="font-size:12px;font-weight:600;color:#0F172A;">
                                            {{ $notif->user->name ?? 'Pegawai' }} • {{ $notif->room->name ?? 'Ruangan' }}
                                        </div>
                                        <div style="font-size:11px;color:#475569;">{{ $notif->title ?? ($notif->purpose ?? 'Pengajuan ruang rapat') }}</div>
                                        <div style="font-size:10px;color:#0F3D6E;font-weight:600;margin-top:2px;">
                                            {{ $formattedTime }} • Menunggu Persetujuan
                                        </div>
                                    </div>
                                @empty
                                    <div style="padding:24px 16px;text-align:center;font-size:12px;color:#64748B;">
                                        Tidak ada notifikasi baru saat ini.
                                    </div>
                                @endforelse
                            </div>
                            @if (! $isAdmin && Route::has('bookings.index'))
                                <div style="padding:8px 16px 2px;border-top:1px solid #F1F5F9;text-align:center;">
                                    <a href="{{ route('bookings.index', ['status' => 'pending']) }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">
                                        Lihat Booking Saya →
                                    </a>
                                </div>
                            @elseif ($isAdmin && Route::has('admin.bookings.history'))
                                <div style="padding:8px 16px 2px;border-top:1px solid #F1F5F9;text-align:center;">
                                    <a href="{{ route('admin.bookings.history') }}" style="font-size:12px;font-weight:600;color:#0F3D6E;text-decoration:none;">
                                        Lihat Semua Riwayat →
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div style="font-size:12px;font-weight:500;color:#475569;background:#F1F5F9;padding:6px 12px;border-radius:8px;white-space:nowrap;">
                        {{ now()->translatedFormat('D, d M Y') }}
                    </div>
                </div>
            </header>

            <main class="mrb-content">
                @if (session('status'))
                    <div style="margin-bottom:20px;border-radius:12px;background:#F1F5F9;border:1px solid #CBD5E1;padding:12px 16px;font-size:13px;color:#0F3D6E;font-weight:500;">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="margin-bottom:20px;border-radius:12px;background:#F1F5F9;border:1px solid #CBD5E1;padding:12px 16px;font-size:13px;color:#0F172A;">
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
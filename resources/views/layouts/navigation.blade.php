<nav x-data="{ open: false }" class="bg-white border-b-2 border-[#0F3D6E] shadow-xs">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo / Identitas Aplikasi -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#0F3D6E] flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-bold tracking-tight text-[#0F172A]">RUANG RAPAT</span>
                            <span class="block text-[11px] font-medium text-[#0F3D6E]">Portal Pemesanan Internal</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                        Beranda & Ketersediaan
                    </a>

                    @if (Route::has('bookings.index'))
                        <a href="{{ route('bookings.index') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('bookings.*') && !request()->routeIs('admin.bookings.history') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                            Daftar Pemesanan
                        </a>
                    @endif

                    @if ((Auth::user()->role ?? null) === 'admin' && Route::has('rooms.index'))
                        <a href="{{ route('rooms.index') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('rooms.*') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                            Kelola Ruangan
                        </a>
                    @endif

                    @if ((Auth::user()->role ?? null) === 'admin' && Route::has('admin.bookings.history'))
                        <a href="{{ route('admin.bookings.history') }}"
                           class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('admin.bookings.history') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                            Riwayat
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ (Auth::user()->role ?? null) === 'admin' ? 'bg-[#0F3D6E] text-white' : 'bg-[#EEF4FA] text-[#0F3D6E]' }}">
                    {{ (Auth::user()->role ?? null) === 'admin' ? 'Administrator' : 'Pegawai' }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm leading-4 font-medium rounded-md text-slate-700 bg-white hover:text-[#0F3D6E] hover:border-[#0F3D6E] focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1.5">
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if (Route::has('profile.edit'))
                            <x-dropdown-link :href="route('profile.edit')">
                                Profil Akun
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                    class="block w-full px-4 py-2 text-start text-sm leading-5 text-slate-700 hover:bg-[#EEF4FA] hover:text-[#0F3D6E] focus:outline-none transition">
                                Keluar
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button type="button" @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-[#0F3D6E] hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-200 bg-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Beranda & Ketersediaan
            </x-responsive-nav-link>

            @if (Route::has('bookings.index'))
                <x-responsive-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*') && !request()->routeIs('admin.bookings.history')">
                    Daftar Pemesanan
                </x-responsive-nav-link>
            @endif

            @if ((Auth::user()->role ?? null) === 'admin' && Route::has('rooms.index'))
                <x-responsive-nav-link :href="route('rooms.index')" :active="request()->routeIs('rooms.*')">
                    Kelola Ruangan
                </x-responsive-nav-link>
            @endif

            @if ((Auth::user()->role ?? null) === 'admin' && Route::has('admin.bookings.history'))
                <x-responsive-nav-link :href="route('admin.bookings.history')" :active="request()->routeIs('admin.bookings.history')">
                    Riwayat
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-slate-200">
            <div class="px-4">
                <div class="font-medium text-base text-[#0F172A]">{{ Auth::user()->name }}</div>
                <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @if (Route::has('profile.edit'))
                    <x-responsive-nav-link :href="route('profile.edit')">
                        Profil Akun
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit"
                            class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-slate-600 hover:text-[#0F3D6E] hover:bg-[#EEF4FA] hover:border-[#0F3D6E] focus:outline-none transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
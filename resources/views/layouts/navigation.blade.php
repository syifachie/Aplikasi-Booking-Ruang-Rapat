<nav x-data="{ open: false }" class="bg-white border-b-2 border-[#0F3D6E] shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#0F3D6E] flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18" />
                            </svg>
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-bold tracking-tight text-[#0F172A]">RUANG RAPAT</span>
                            <span class="block text-[11px] font-medium text-[#0F3D6E]">Panel Administrator</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.bookings.history') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('admin.bookings.history') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                        Pesan &amp; Riwayat
                    </a>
                    <a href="{{ route('rooms.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('rooms.*') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                        Kelola Ruangan
                    </a>
                    <a href="{{ route('divisions.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('divisions.*') ? 'border-[#0F3D6E] text-[#0F3D6E] font-semibold' : 'border-transparent text-slate-600 hover:text-[#0F3D6E] hover:border-slate-300' }}">
                        Kelola Divisi
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

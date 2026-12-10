<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Beranda & Ketersediaan Ruang Rapat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Pantau status ruang rapat dan jadwal terpakai sebelum mengajukan pemesanan
            </p>
        </div>

        @if (auth()->check() && auth()->user()->role !== 'admin')
            <a href="{{ route('bookings.create', ['date' => $selectedDate]) }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
                Ajukan Pemesanan
            </a>
        @endif
    </x-slot>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-slate-500">Ruang Rapat Aktif</div>
            <div class="text-2xl font-bold text-[#00336C] mt-1">{{ $activeRoomsCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-slate-500">Jadwal Aktif ({{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }})</div>
            <div class="text-2xl font-bold text-[#0093DD] mt-1">{{ $todayBookingsCount }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="text-xs font-medium text-slate-500">Menunggu Persetujuan</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $pendingCount }}</div>
        </div>
    </div>

    <!-- Filter Tanggal -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label for="date" class="block text-xs font-semibold text-[#00336C] mb-1">
                    Pilih Tanggal Ketersediaan
                </label>
                <input type="date" id="date" name="date" value="{{ $selectedDate }}"
                       class="rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
            </div>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
                Tampilkan Jadwal
            </button>
            @if ($selectedDate !== now()->format('Y-m-d'))
                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                    Hari Ini
                </a>
            @endif
        </form>
    </div>

    <!-- Daftar Ruang Rapat -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($rooms as $room)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-base font-semibold text-[#00336C]">{{ $room->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $room->location ?? 'Lokasi belum diatur' }}</p>
                        </div>
                        @if ($room->is_active)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#EBF5FF] text-[#00336C] border border-[#0093DD]/30">
                                Aktif
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 space-y-1.5 text-xs text-slate-600 border-t border-slate-100 pt-3">
                        <div><span class="font-medium text-slate-800">Kapasitas:</span> {{ $room->capacity }} Orang</div>
                        <div><span class="font-medium text-slate-800">Fasilitas:</span> {{ $room->facilities ?? '-' }}</div>
                    </div>

                    <div class="mt-4">
                        <div class="text-xs font-semibold text-[#00336C] mb-2">
                            Jadwal Terpakai ({{ \Carbon\Carbon::parse($selectedDate)->format('d/m/Y') }})
                        </div>
                        @if ($room->bookings->isEmpty())
                            <p class="text-xs text-slate-400 bg-[#F4F8FC] rounded-lg px-3 py-2">
                                Belum ada jadwal pemesanan pada tanggal ini.
                            </p>
                        @else
                            <ul class="space-y-1.5">
                                @foreach ($room->bookings as $item)
                                    <li class="text-xs bg-[#F4F8FC] border border-slate-200/80 rounded-lg px-3 py-2 flex items-center justify-between gap-2">
                                        <div>
                                            <span class="font-semibold text-[#00336C]">
                                                {{ $item->start_time->format('H:i') }} - {{ $item->end_time->format('H:i') }}
                                            </span>
                                            <span class="text-slate-700 block truncate max-w-[170px]">{{ $item->title }}</span>
                                        </div>
                                        <span class="text-[11px] px-2 py-0.5 rounded {{ $item->status === 'approved' ? 'bg-[#00336C] text-white' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $item->status === 'approved' ? 'Disetujui' : 'Menunggu' }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                @if (auth()->check() && auth()->user()->role !== 'admin')
                    <div class="mt-5 pt-3 border-t border-slate-100">
                        @if ($room->is_active)
                            <a href="{{ route('bookings.create', ['room_id' => $room->id, 'date' => $selectedDate]) }}"
                               class="w-full inline-flex justify-center items-center px-4 py-2 rounded-lg border border-[#00336C] text-[#00336C] text-xs font-semibold hover:bg-[#00336C] hover:text-white transition">
                                Pesan Ruang Ini
                            </a>
                        @else
                            <span class="w-full inline-flex justify-center items-center px-4 py-2 rounded-lg bg-slate-100 text-slate-400 text-xs font-medium cursor-not-allowed">
                                Ruangan Sedang Nonaktif
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada ruang rapat yang tersedia.
            </div>
        @endforelse
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Daftar Pemesanan Ruang Rapat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ Auth::user()->role === 'admin' ? 'Kelola persetujuan seluruh pengajuan pemesanan' : 'Pantau status pengajuan pemesanan ruang rapat Anda' }}
            </p>
        </div>

        <a href="{{ route('bookings.create') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
            Ajukan Pemesanan
        </a>
    </x-slot>

    <!-- Filter Status -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5">
        <form method="GET" action="{{ route('bookings.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="status" class="block text-xs font-semibold text-[#00336C] mb-1">Filter Status</label>
                <select id="status" name="status" class="rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
                Terapkan
            </button>
            @if (request()->filled('status'))
                <a href="{{ route('bookings.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-[#F4F8FC] text-[#00336C] text-left">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Ruang & Agenda</th>
                        @if (Auth::user()->role === 'admin')
                            <th class="px-5 py-3.5 font-semibold">Pemohon</th>
                        @endif
                        <th class="px-5 py-3.5 font-semibold">Jadwal</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-[#F4F8FC]/60 transition">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#00336C]">{{ $booking->room->name }}</div>
                                <div class="text-slate-800">{{ $booking->title }}</div>
                                @if ($booking->notes)
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $booking->notes }}</div>
                                @endif
                            </td>
                            @if (Auth::user()->role === 'admin')
                                <td class="px-5 py-4 text-slate-700 whitespace-nowrap">
                                    {{ $booking->user->name }}
                                </td>
                            @endif
                            <td class="px-5 py-4 text-slate-700 whitespace-nowrap text-xs">
                                <div class="font-medium text-slate-900">{{ $booking->start_time->format('d M Y') }}</div>
                                <div>{{ $booking->start_time->format('H:i') }} - {{ $booking->end_time->format('H:i') }}</div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @switch($booking->status)
                                    @case('approved')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#EBF5FF] text-[#00336C] border border-[#0093DD]/30">Disetujui</span>
                                        @break
                                    @case('rejected')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                                        @break
                                    @case('cancelled')
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">Dibatalkan</span>
                                        @break
                                    @default
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">Menunggu</span>
                                @endswitch
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    @if (Auth::user()->role === 'admin' && $booking->status === 'pending')
                                        <form action="{{ route('bookings.status', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 rounded-md bg-[#00336C] text-white text-xs font-medium hover:bg-[#002652] transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('bookings.status', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 rounded-md border border-red-200 text-red-700 text-xs font-medium hover:bg-red-50 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    @if (in_array($booking->status, ['pending', 'approved']) && ($booking->user_id === Auth::id() || Auth::user()->role === 'admin'))
                                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST"
                                              onsubmit="return confirm('Batalkan pemesanan ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-3 py-1.5 rounded-md border border-slate-300 text-slate-700 text-xs font-medium hover:bg-slate-50 transition">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data pemesanan ruang rapat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-[#F4F8FC]/50">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
</x-app-layout> 
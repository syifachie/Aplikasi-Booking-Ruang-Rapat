<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-[#00336C] leading-tight">
                Ajukan Pemesanan Ruang Rapat
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Isi detail agenda dan pastikan rentang waktu tidak bentrok dengan jadwal lain
            </p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
            Kembali ke Beranda
        </a>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
            <form action="{{ route('bookings.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="room_id" class="block text-sm font-medium text-[#00336C] mb-1">
                        Pilih Ruang Rapat <span class="text-red-600">*</span>
                    </label>
                    <select id="room_id" name="room_id" required
                            class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                        <option value="">-- Pilih Ruang Rapat Aktif --</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" {{ (string) old('room_id', $selectedRoomId) === (string) $room->id ? 'selected' : '' }}>
                                {{ $room->name }} (Kapasitas {{ $room->capacity }} orang{{ $room->location ? ' - ' . $room->location : '' }})
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-[#00336C] mb-1">
                        Agenda / Judul Rapat <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Rapat Koordinasi Program Kerja Bulanan"
                           class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-[#00336C] mb-1">
                            Waktu Mulai <span class="text-red-600">*</span>
                        </label>
                        <input type="datetime-local" id="start_time" name="start_time"
                               value="{{ old('start_time', $selectedDate . 'T09:00') }}" required
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                        @error('start_time')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-sm font-medium text-[#00336C] mb-1">
                            Waktu Selesai <span class="text-red-600">*</span>
                        </label>
                        <input type="datetime-local" id="end_time" name="end_time"
                               value="{{ old('end_time', $selectedDate . 'T11:00') }}" required
                               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
                        @error('end_time')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-[#00336C] mb-1">
                        Catatan Tambahan
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                              placeholder="Kebutuhan teknis atau catatan tambahan (opsional)"
                              class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('bookings.index') }}"
                       class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-[#00336C] text-white text-sm font-medium hover:bg-[#002652] transition">
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>

        <!-- Informasi Jadwal Terpakai -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
            <h3 class="text-sm font-semibold text-[#00336C]">
                Jadwal Terpakai ({{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }})
            </h3>
            <p class="text-xs text-slate-500 mt-1">
                Jadwal berstatus menunggu atau disetujui pada ruangan terpilih.
            </p>

            <div class="mt-4 space-y-2">
                @forelse ($existingBookings as $item)
                    <div class="rounded-lg bg-[#F4F8FC] border border-slate-200 p-3 text-xs">
                        <div class="font-semibold text-[#00336C]">
                            {{ $item->start_time->format('H:i') }} - {{ $item->end_time->format('H:i') }} WIB
                        </div>
                        <div class="text-slate-800 mt-0.5">{{ $item->title }}</div>
                        <div class="text-slate-500 mt-0.5">Oleh: {{ $item->user->name }}</div>
                    </div>
                @empty
                    <div class="rounded-lg bg-[#F4F8FC] p-3 text-xs text-slate-500">
                        Pilih ruang rapat dari beranda atau periksa daftar pemesanan untuk melihat jadwal terpakai.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
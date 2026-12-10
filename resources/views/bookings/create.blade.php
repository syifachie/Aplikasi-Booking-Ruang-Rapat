<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <!-- Tanggal Pemesanan -->
    <div>
        <label for="booking_date" class="block text-xs font-semibold text-[#00336C] mb-1">
            Tanggal Pemesanan <span class="text-red-600">*</span>
        </label>
        <input type="date"
               id="booking_date"
               name="booking_date"
               min="{{ now()->format('Y-m-d') }}"
               value="{{ old('booking_date', $selectedDate ?? now()->format('Y-m-d')) }}"
               required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
        <x-input-error :messages="$errors->get('booking_date')" class="mt-1 text-xs" />
    </div>

    <!-- Waktu Mulai -->
    <div>
        <label for="start_time" class="block text-xs font-semibold text-[#00336C] mb-1">
            Waktu Mulai <span class="text-red-600">*</span>
        </label>
        <input type="time"
               id="start_time"
               name="start_time"
               value="{{ old('start_time') }}"
               required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
        <x-input-error :messages="$errors->get('start_time')" class="mt-1 text-xs" />
    </div>

    <!-- Waktu Selesai -->
    <div>
        <label for="end_time" class="block text-xs font-semibold text-[#00336C] mb-1">
            Waktu Selesai <span class="text-red-600">*</span>
        </label>
        <input type="time"
               id="end_time"
               name="end_time"
               value="{{ old('end_time') }}"
               required
               class="w-full rounded-lg border-slate-300 text-sm focus:border-[#0093DD] focus:ring-[#0093DD]">
        <x-input-error :messages="$errors->get('end_time')" class="mt-1 text-xs" />
    </div>
</div>
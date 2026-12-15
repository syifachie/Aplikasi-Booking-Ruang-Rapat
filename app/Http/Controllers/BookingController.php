<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Division;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private function loadPublicScheduleData(Request $request): array
    {
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        try {
            $selectedDate = Carbon::parse($selectedDate)->format('Y-m-d');
        } catch (\Throwable) {
            $selectedDate = now()->format('Y-m-d');
        }

        $rooms = Room::where('is_active', true)
            ->with(['bookings' => function ($q) use ($selectedDate) {
                $q->with(['division', 'user'])
                    ->where('status', 'approved')
                    ->whereDate('start_time', $selectedDate)
                    ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        $todaySchedules = Booking::with(['room', 'division', 'user'])
            ->where('status', 'approved')
            ->whereDate('start_time', $selectedDate)
            ->orderBy('start_time')
            ->orderBy('room_id')
            ->get();

        return [
            'selectedDate' => $selectedDate,
            'rooms' => $rooms,
            'todaySchedules' => $todaySchedules,
            'timeSlots' => Booking::TIME_SLOTS,
        ];
    }

    public function publicForm(Request $request)
    {
        $data = $this->loadPublicScheduleData($request);
        $divisions = Division::where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedRoomId = $request->query('room_id') ?? ($data['rooms']->first()->id ?? null);
        $requestedSlot = $request->query('slot');
        $preselectedSlots = ($requestedSlot && array_key_exists($requestedSlot, Booking::TIME_SLOTS))
            ? [$requestedSlot]
            : [];

        return view('booking-form', array_merge($data, [
            'divisions' => $divisions,
            'selectedRoomId' => $selectedRoomId,
            'preselectedSlots' => $preselectedSlots,
        ]));
    }

    public function publicSchedule(Request $request)
    {
        $data = $this->loadPublicScheduleData($request);

        return view('booking-schedule', $data);
    }

    public function submitPublicBooking(Request $request)
    {
        $allowedSlotStarts = array_keys(Booking::TIME_SLOTS);

        $validated = $request->validate([
            'requester_name' => ['required', 'string', 'max:255'],
            'division_id' => ['required', 'exists:divisions,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date'],
            'slots' => ['required', 'array', 'min:1'],
            'slots.*' => ['required', 'string', Rule::in($allowedSlotStarts)],
            'purpose' => ['nullable', 'string', 'max:255'],
        ], [
            'requester_name.required' => 'Nama pemesan wajib diisi.',
            'division_id.required' => 'Divisi wajib dipilih.',
            'room_id.required' => 'Ruangan wajib dipilih.',
            'booking_date.required' => 'Tanggal booking wajib dipilih.',
            'slots.required' => 'Pilih minimal satu jam yang tersedia.',
            'slots.min' => 'Pilih minimal satu jam yang tersedia.',
            'slots.*.in' => 'Slot jam yang dipilih tidak valid.',
        ]);

        $selectedSlots = array_values(array_unique($validated['slots']));
        sort($selectedSlots);

        // Ensure chosen predefined slots are contiguous (no gaps)
        for ($i = 0; $i < count($selectedSlots) - 1; $i++) {
            $expectedNext = Booking::TIME_SLOTS[$selectedSlots[$i]] ?? null;
            if ($expectedNext !== $selectedSlots[$i + 1]) {
                return back()
                    ->withInput()
                    ->withErrors(['slots' => 'Pilih rentang jam yang berurutan tanpa jeda.']);
            }
        }

        $room = Room::where('id', $validated['room_id'])
            ->where('is_active', true)
            ->first();

        if (! $room) {
            return back()
                ->withInput()
                ->withErrors(['room_id' => 'Ruangan sedang dalam pemeliharaan atau tidak aktif.']);
        }

        $division = Division::where('id', $validated['division_id'])
            ->where('is_active', true)
            ->first();

        if (! $division) {
            return back()
                ->withInput()
                ->withErrors(['division_id' => 'Divisi tidak ditemukan atau sedang nonaktif.']);
        }

        $bookingDate = Carbon::parse($validated['booking_date'])->format('Y-m-d');
        $startSlot = $selectedSlots[0];
        $endSlot = Booking::TIME_SLOTS[$selectedSlots[count($selectedSlots) - 1]];

        $startAt = Carbon::parse($bookingDate . ' ' . $startSlot);
        $endAt = Carbon::parse($bookingDate . ' ' . $endSlot);

        $requesterName = trim($validated['requester_name']);
        $purpose = isset($validated['purpose']) ? trim($validated['purpose']) : null;
        $titleText = ! empty($purpose) ? $purpose : 'Rapat ' . $division->name;

        // Atomic First-Come-First-Served (FCFS) evaluation
        $result = DB::transaction(function () use (
            $room,
            $division,
            $bookingDate,
            $startAt,
            $endAt,
            $requesterName,
            $purpose,
            $titleText
        ) {
            // Serialize concurrent requests targeting the same room
            Room::where('id', $room->id)->lockForUpdate()->first();

            $existingApproved = Booking::with(['division', 'user'])
                ->where('room_id', $room->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $endAt)
                ->where('end_time', '>', $startAt)
                ->orderBy('created_at')
                ->orderBy('id')
                ->first();

            if ($existingApproved === null) {
                $booking = Booking::create([
                    'booking_code' => $this->generateBookingCode(),
                    'user_id' => null,
                    'room_id' => $room->id,
                    'division_id' => $division->id,
                    'requester_name' => $requesterName,
                    'division_name' => $division->name,
                    'title' => $titleText,
                    'booking_date' => $bookingDate,
                    'purpose' => $purpose,
                    'start_time' => $startAt,
                    'end_time' => $endAt,
                    'status' => 'approved',
                    'is_read_by_admin' => false,
                ]);

                return [
                    'type' => 'approved',
                    'booking_code' => $booking->booking_code,
                    'requester_name' => $booking->requester_name,
                    'division_name' => $booking->division_name,
                    'room_name' => $room->name,
                    'room_location' => $room->location ?? '-',
                    'date_formatted' => $startAt->translatedFormat('l, d F Y'),
                    'time_range' => $startAt->format('H:i') . ' - ' . $endAt->format('H:i') . ' WIB',
                    'purpose' => $booking->title,
                    'submitted_at' => $booking->created_at->format('d/m/Y H:i:s') . ' WIB',
                ];
            }

            $holderName = $existingApproved->display_requester_name;
            $holderDivision = $existingApproved->display_division_name;
            $holderTime = Carbon::parse($existingApproved->start_time)->format('H:i')
                . ' - '
                . Carbon::parse($existingApproved->end_time)->format('H:i');

            $rejectionReason = "Ditolak otomatis: Ruangan sedang dipakai oleh {$holderName} (Divisi {$holderDivision}) pada jam {$holderTime} WIB.";

            Booking::create([
                'booking_code' => $this->generateBookingCode(),
                'user_id' => null,
                'room_id' => $room->id,
                'division_id' => $division->id,
                'requester_name' => $requesterName,
                'division_name' => $division->name,
                'title' => $titleText,
                'booking_date' => $bookingDate,
                'purpose' => $purpose,
                'start_time' => $startAt,
                'end_time' => $endAt,
                'status' => 'rejected',
                'rejection_reason' => $rejectionReason,
                'is_read_by_admin' => false,
            ]);

            return [
                'type' => 'rejected',
                'requester_name' => $requesterName,
                'division_name' => $division->name,
                'room_name' => $room->name,
                'date_formatted' => $startAt->translatedFormat('l, d F Y'),
                'requested_time' => $startAt->format('H:i') . ' - ' . $endAt->format('H:i') . ' WIB',
                'holder_name' => $holderName,
                'holder_division' => $holderDivision,
                'holder_time' => $holderTime . ' WIB',
                'holder_purpose' => $existingApproved->title ?? 'Rapat',
                'message' => "Booking ditolak karena ruangan {$room->name} pada jam tersebut sudah lebih dulu dibooking dan sedang dipakai oleh {$holderName} (Divisi {$holderDivision}).",
            ];
        });

        return redirect()
            ->route('booking.form', ['date' => $bookingDate, 'room_id' => $room->id])
            ->with('booking_result', $result);
    }

    private function generateBookingCode(): string
    {
        do {
            $code = 'BK-' . strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }

    public function show(Request $request, Booking $booking)
    {
        if (! $booking->is_read_by_admin) {
            $booking->update(['is_read_by_admin' => true]);
        }

        $booking->load(['room', 'division', 'user']);
        $isAdmin = ($request->user()->role ?? null) === 'admin';

        return view('bookings.show', compact('booking', 'isAdmin'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (($request->user()->role ?? null) !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,cancelled'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status'] === 'approved') {
            $hasConflict = Booking::with(['division', 'user'])
                ->where('room_id', $booking->room_id)
                ->where('id', '!=', $booking->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->first();

            if ($hasConflict) {
                return back()->with(
                    'error',
                    "Tidak dapat menyetujui karena jam tersebut sudah dipakai oleh {$hasConflict->display_requester_name} (Divisi {$hasConflict->display_division_name})."
                );
            }
        }

        $noteText = trim((string) ($validated['admin_note'] ?? ''));

        $payload = [
            'status' => $validated['status'],
            'is_read_by_admin' => true,
            'rejection_reason' => $validated['status'] === 'rejected'
                ? (trim((string) ($validated['rejection_reason'] ?? '')) ?: 'Ditolak oleh admin.')
                : null,
            'admin_note' => $validated['status'] === 'approved'
                ? ($noteText !== '' ? $noteText : null)
                : null,
        ];

        $booking->update($payload);

        $statusLabel = match ($validated['status']) {
            'approved' => 'disetujui',
            'rejected' => 'ditolak',
            'cancelled' => 'dibatalkan (slot jam kini tersedia kembali)',
        };

        return back()->with('status', "Status booking berhasil {$statusLabel}.");
    }

    public function markAsRead(Booking $booking)
    {
        $booking->update(['is_read_by_admin' => true]);

        return back()->with('status', 'Pesan booking ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        Booking::where('is_read_by_admin', false)->update(['is_read_by_admin' => true]);

        return back()->with('status', 'Semua pesan booking masuk ditandai sudah dibaca.');
    }

    public function history(Request $request)
    {
        $query = Booking::with(['room', 'division', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('division_id')) {
            $query->where('division_id', $request->integer('division_id'));
        }

        if ($request->filled('date')) {
            $selectedDate = (string) $request->string('date');
            $query->where(function ($q) use ($selectedDate) {
                $q->whereDate('start_time', $selectedDate)
                    ->orWhereDate('booking_date', $selectedDate);
            });
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('requester_name', 'like', "%{$search}%")
                    ->orWhere('division_name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhere('rejection_reason', 'like', "%{$search}%")
                    ->orWhereHas('room', fn ($rq) => $rq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('division', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $rooms = Room::orderBy('name')->get();
        $divisions = Division::orderBy('name')->get();
        $unreadCount = Booking::where('is_read_by_admin', false)->count();

        return view('bookings.history', compact('bookings', 'rooms', 'divisions', 'unreadCount'));
    }
}

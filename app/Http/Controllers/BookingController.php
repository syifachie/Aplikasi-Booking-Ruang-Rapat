<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BookingController extends Controller
{
    private array $columnCache = [];

    private function hasBookingColumn(string $column): bool
    {
        if (! array_key_exists($column, $this->columnCache)) {
            $this->columnCache[$column] = Schema::hasColumn('bookings', $column);
        }

        return $this->columnCache[$column];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = ($user->role ?? null) === 'admin';

        $query = Booking::with(['room', 'user'])->latest();

        if (! $isAdmin) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('date')) {
            $selectedDate = $request->string('date');
            $hasBookingDateCol = $this->hasBookingColumn('booking_date');

            $query->where(function ($q) use ($selectedDate, $hasBookingDateCol) {
                $q->whereDate('start_time', $selectedDate);
                if ($hasBookingDateCol) {
                    $q->orWhereDate('booking_date', $selectedDate);
                }
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $hasPurposeCol = $this->hasBookingColumn('purpose');

            $query->where(function ($q) use ($search, $hasPurposeCol) {
                $q->where('title', 'like', "%{$search}%");
                if ($hasPurposeCol) {
                    $q->orWhere('purpose', 'like', "%{$search}%");
                }
                $q->orWhereHas('room', fn ($rq) => $rq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(10)->withQueryString();
        $rooms = Room::orderBy('name')->get();

        $pendingQuery = Booking::where('status', 'pending');
        if (! $isAdmin) {
            $pendingQuery->where('user_id', $user->id);
        }
        $pendingBookingsCount = $pendingQuery->count();

        return view('bookings.index', compact('bookings', 'rooms', 'pendingBookingsCount'));
    }

    public function create(Request $request)
    {
        if (($request->user()->role ?? null) === 'admin') {
            abort(403, 'Booking manual oleh admin dinonaktifkan.');
        }

        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $rooms = Room::where('is_active', true)
            ->with(['bookings' => function ($q) use ($selectedDate) {
                $q->whereIn('status', ['pending', 'approved'])
                    ->whereDate('start_time', $selectedDate)
                    ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        $selectedRoomId = $request->query('room_id') ?? ($rooms->first()->id ?? null);

        return view('bookings.create', compact('rooms', 'selectedRoomId', 'selectedDate'));
    }

    public function store(Request $request)
    {
        if (($request->user()->role ?? null) === 'admin') {
            abort(403, 'Booking manual oleh admin dinonaktifkan.');
        }

        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'purpose' => ['nullable', 'string', 'max:255'],
        ]);

        $room = Room::where('id', $validated['room_id'])
            ->where('is_active', true)
            ->first();

        if (! $room) {
            return back()
                ->withInput()
                ->with('error', 'Ruangan sedang dalam pemeliharaan atau tidak aktif.');
        }

        $startAt = Carbon::parse($validated['booking_date'].' '.$validated['start_time']);
        $endAt = Carbon::parse($validated['booking_date'].' '.$validated['end_time']);

        $hasConflict = Booking::where('room_id', $room->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $endAt)
            ->where('end_time', '>', $startAt)
            ->exists();

        if ($hasConflict) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok dengan booking lain pada ruangan dan rentang waktu tersebut.');
        }

        $titleText = ! empty($validated['purpose']) ? $validated['purpose'] : 'Rapat Ruang Meeting';

        $data = [
            'user_id' => $request->user()->id,
            'room_id' => $room->id,
            'title' => $titleText,
            'start_time' => $startAt,
            'end_time' => $endAt,
            'status' => 'pending',
        ];

        if ($this->hasBookingColumn('booking_date')) {
            $data['booking_date'] = $validated['booking_date'];
        }

        if ($this->hasBookingColumn('purpose')) {
            $data['purpose'] = $validated['purpose'] ?? null;
        }

        Booking::create($data);

        return redirect()
            ->route('bookings.index')
            ->with('status', 'Pengajuan booking ruang rapat berhasil dikirim dan menunggu persetujuan.');
    }

    public function show(Request $request, Booking $booking)
    {
        $user = $request->user();
        $isAdmin = ($user->role ?? null) === 'admin';

        if (! $isAdmin && $booking->user_id !== $user->id) {
            abort(403);
        }

        $booking->load(['room', 'user']);

        return view('bookings.show', compact('booking', 'isAdmin'));
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== $request->user()->id && ($request->user()->role ?? null) !== 'admin') {
            abort(403);
        }

        if (! in_array($booking->status, ['pending', 'approved'], true)) {
            return redirect()
                ->route('bookings.index')
                ->with('error', 'Booking ini tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('bookings.index')
            ->with('status', 'Booking berhasil dibatalkan.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (($request->user()->role ?? null) !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected,cancelled'],
            'rejection_reason' => ['nullable', 'string', 'max:255'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['status'] === 'approved') {
            $hasConflict = Booking::where('room_id', $booking->room_id)
                ->where('id', '!=', $booking->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($hasConflict) {
                return back()->with('error', 'Tidak dapat menyetujui karena sudah ada booking lain yang disetujui di jam yang sama.');
            }
        }

        $payload = [
            'status' => $validated['status'],
        ];

        $noteText = trim((string) ($validated['admin_note'] ?? ''));

        if ($this->hasBookingColumn('rejection_reason')) {
            $payload['rejection_reason'] = $validated['status'] === 'rejected'
                ? (trim((string) ($validated['rejection_reason'] ?? '')) ?: 'Ditolak oleh admin.')
                : null;
        }

        if ($this->hasBookingColumn('admin_note')) {
            $payload['admin_note'] = $validated['status'] === 'approved'
                ? ($noteText !== '' ? $noteText : null)
                : null;
        } elseif ($this->hasBookingColumn('notes')) {
            if ($validated['status'] === 'approved' && $noteText !== '') {
                $payload['notes'] = $noteText;
            } elseif ($validated['status'] !== 'approved') {
                $payload['notes'] = null;
            }
        }

        $booking->update($payload);

        $statusLabel = match ($validated['status']) {
            'approved' => 'disetujui',
            'rejected' => 'ditolak',
            'cancelled' => 'dibatalkan',
            default => 'ditandai menunggu',
        };

        return back()->with('status', "Booking berhasil {$statusLabel}.");
    }

    public function history(Request $request)
    {
        $query = Booking::with(['room', 'user'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->integer('room_id'));
        }

        if ($request->filled('date')) {
            $selectedDate = $request->string('date');
            $hasBookingDateCol = $this->hasBookingColumn('booking_date');

            $query->where(function ($q) use ($selectedDate, $hasBookingDateCol) {
                $q->whereDate('start_time', $selectedDate);
                if ($hasBookingDateCol) {
                    $q->orWhereDate('booking_date', $selectedDate);
                }
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $hasPurposeCol = $this->hasBookingColumn('purpose');
            $hasRejectionReasonCol = $this->hasBookingColumn('rejection_reason');
            $hasAdminNoteCol = $this->hasBookingColumn('admin_note');
            $hasNotesCol = $this->hasBookingColumn('notes');

            $query->where(function ($q) use (
                $search,
                $hasPurposeCol,
                $hasRejectionReasonCol,
                $hasAdminNoteCol,
                $hasNotesCol
            ) {
                $q->where('title', 'like', "%{$search}%");

                if ($hasPurposeCol) {
                    $q->orWhere('purpose', 'like', "%{$search}%");
                }

                if ($hasRejectionReasonCol) {
                    $q->orWhere('rejection_reason', 'like', "%{$search}%");
                }

                if ($hasAdminNoteCol) {
                    $q->orWhere('admin_note', 'like', "%{$search}%");
                }

                if ($hasNotesCol) {
                    $q->orWhere('notes', 'like', "%{$search}%");
                }

                $q->orWhereHas('room', fn ($rq) => $rq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $rooms = Room::orderBy('name')->get();

        return view('bookings.history', compact('bookings', 'rooms'));
    }
}
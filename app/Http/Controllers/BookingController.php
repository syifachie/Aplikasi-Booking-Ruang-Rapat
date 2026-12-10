<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['room', 'user'])
            ->orderByDesc('start_time');

        // User biasa hanya melihat pemesanan miliknya sendiri
        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->paginate(10)->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        // Admin tidak diperbolehkan membuat pemesanan ruangan
        if ($request->user()->role === 'admin') {
            abort(403, 'Admin tidak dapat mengajukan pemesanan ruang rapat.');
        }

        $rooms = Room::where('is_active', true)->orderBy('name')->get();
        $selectedRoomId = $request->query('room_id');
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $existingBookings = collect();
        if ($selectedRoomId) {
            $existingBookings = Booking::with('user')
                ->where('room_id', $selectedRoomId)
                ->whereIn('status', ['pending', 'approved'])
                ->whereDate('start_time', $selectedDate)
                ->orderBy('start_time')
                ->get();
        }

        return view('bookings.create', compact(
            'rooms',
            'selectedRoomId',
            'selectedDate',
            'existingBookings'
        ));
    }

    public function store(Request $request)
    {
        // Admin tidak diperbolehkan membuat pemesanan ruangan
        if ($request->user()->role === 'admin') {
            abort(403, 'Admin tidak dapat mengajukan pemesanan ruang rapat.');
        }

        $validated = $request->validate([
            'room_id'    => ['required', 'exists:rooms,id'],
            'title'      => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date', 'after:now'],
            'end_time'   => ['required', 'date', 'after:start_time'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ], [
            'room_id.required'    => 'Ruang rapat wajib dipilih.',
            'room_id.exists'      => 'Ruang rapat tidak ditemukan.',
            'title.required'      => 'Judul atau agenda rapat wajib diisi.',
            'start_time.required' => 'Tanggal dan waktu mulai wajib diisi.',
            'start_time.after'    => 'Waktu mulai harus lebih dari waktu sekarang.',
            'end_time.required'   => 'Tanggal dan waktu selesai wajib diisi.',
            'end_time.after'      => 'Waktu selesai harus lebih akhir dari waktu mulai.',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        if (! $room->is_active) {
            return back()
                ->withInput()
                ->with('error', 'Ruang rapat sedang nonaktif dan tidak dapat dipesan.');
        }

        $start = Carbon::parse($validated['start_time']);
        $end = Carbon::parse($validated['end_time']);

        // Pastikan pemesanan berada pada tanggal yang sama dan minimal 15 menit
        if (! $start->isSameDay($end)) {
            return back()
                ->withInput()
                ->with('error', 'Waktu mulai dan waktu selesai harus pada tanggal yang sama.');
        }

        if ($start->diffInMinutes($end) < 15) {
            return back()
                ->withInput()
                ->with('error', 'Durasi pemesanan ruang rapat minimal 15 menit.');
        }

        // Cegah irisan waktu dengan jadwal pending atau approved
        $conflict = Booking::where('room_id', $room->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->with('error', 'Jadwal bentrok dengan pemesanan lain pada ruang dan rentang waktu tersebut.');
        }

        Booking::create([
            'user_id'    => $request->user()->id,
            'room_id'    => $room->id,
            'title'      => $validated['title'],
            'start_time' => $start,
            'end_time'   => $end,
            'status'     => 'pending',
            'notes'      => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('status', 'Pengajuan pemesanan ruang rapat berhasil dikirim.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        if ($booking->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            abort(403);
        }

        if (in_array($booking->status, ['rejected', 'cancelled'])) {
            return back()->with('error', 'Pemesanan ini sudah tidak aktif.');
        }

        if ($request->user()->role !== 'admin' && $booking->start_time->isPast()) {
            return back()->with('error', 'Pemesanan yang sudah berjalan atau lewat tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('status', 'Pemesanan ruang rapat telah dibatalkan.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pemesanan berstatus menunggu yang dapat diproses.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        // Jika disetujui, pastikan tidak ada jadwal approved lain yang bentrok
        if ($validated['status'] === 'approved') {
            $conflict = Booking::where('room_id', $booking->room_id)
                ->where('id', '!=', $booking->id)
                ->where('status', 'approved')
                ->where('start_time', '<', $booking->end_time)
                ->where('end_time', '>', $booking->start_time)
                ->exists();

            if ($conflict) {
                return back()->with('error', 'Tidak dapat menyetujui karena sudah ada jadwal disetujui yang bentrok.');
            }
        }

        $booking->update(['status' => $validated['status']]);

        return back()->with('status', 'Status pemesanan berhasil diperbarui.');
    }
}
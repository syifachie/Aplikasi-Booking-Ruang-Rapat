<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Models\Booking;
use App\Models\Division;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Publik Utama: Formulir Booking Ruang Rapat & Runtunan Jadwal Jam (Terpisah)
Route::get('/', [BookingController::class, 'publicForm'])->name('booking.form');
Route::get('/jadwal', [BookingController::class, 'publicSchedule'])->name('booking.schedule');
Route::post('/booking', [BookingController::class, 'submitPublicBooking'])->name('booking.submit');

// Redirect legacy user booking URL to public booking form
Route::get('/bookings/create', fn () => redirect()->route('booking.form'));

// Panel Administrator (Login Admin saja)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $totalRoomsCount = Room::count();
        $totalDivisionsCount = Division::where('is_active', true)->count();
        $todayBookingsCount = Booking::where('status', 'approved')
            ->whereDate('start_time', $selectedDate)
            ->count();
        $approvedCount = Booking::where('status', 'approved')->count();
        $rejectedCount = Booking::where('status', 'rejected')->count();
        $unreadMessagesCount = Booking::where('is_read_by_admin', false)->count();

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $chartLabels[] = $day->translatedFormat('D');
            $chartValues[] = Booking::where('status', 'approved')
                ->whereDate('start_time', $day->toDateString())
                ->count();
        }

        $todaySchedules = Booking::with(['room', 'division', 'user'])
            ->where('status', 'approved')
            ->whereDate('start_time', $selectedDate)
            ->orderBy('start_time')
            ->get();

        $incomingMessages = Booking::with(['room', 'division', 'user'])
            ->latest()
            ->take(8)
            ->get();

        $rooms = Room::with(['bookings' => function ($q) use ($selectedDate) {
            $q->with(['division', 'user'])
                ->where('status', 'approved')
                ->whereDate('start_time', $selectedDate)
                ->orderBy('start_time');
        }])
            ->orderBy('name')
            ->get();

        $divisions = Division::withCount('bookings')->orderBy('name')->get();

        $totalAllBookings = Booking::count();
        $rejectedOrCancelledCount = Booking::whereIn('status', ['rejected', 'cancelled'])->count();
        $utilizationRate = $totalAllBookings > 0
            ? round(($approvedCount / $totalAllBookings) * 100)
            : 0;

        return view('dashboard', compact(
            'selectedDate',
            'totalRoomsCount',
            'totalDivisionsCount',
            'todayBookingsCount',
            'approvedCount',
            'rejectedCount',
            'unreadMessagesCount',
            'chartLabels',
            'chartValues',
            'todaySchedules',
            'incomingMessages',
            'rooms',
            'divisions',
            'utilizationRate',
            'rejectedOrCancelledCount'
        ));
    })->name('dashboard');

    Route::prefix('admin')->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::resource('divisions', DivisionController::class);
        Route::get('/bookings/history', [BookingController::class, 'history'])->name('admin.bookings.history');
        Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::patch('/bookings/{booking}/read', [BookingController::class, 'markAsRead'])->name('admin.bookings.read');
        Route::post('/bookings/mark-read', [BookingController::class, 'markAllRead'])->name('admin.bookings.mark-read');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

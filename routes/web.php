<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $selectedDate = $request->query('date', now()->format('Y-m-d'));
        $isAdmin = ($request->user()->role ?? null) === 'admin';

        $totalRoomsCount = Room::count();
        $todayBookingsCount = Booking::whereIn('status', ['pending', 'approved'])
            ->whereDate('start_time', $selectedDate)
            ->count();
        $pendingCount = Booking::where('status', 'pending')->count();
        $approvedCount = Booking::where('status', 'approved')->count();

        $chartLabels = [];
        $chartValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $chartLabels[] = $day->translatedFormat('D');
            $chartValues[] = Booking::whereIn('status', ['approved', 'pending'])
                ->whereDate('start_time', $day->toDateString())
                ->count();
        }

        $recommendedRoom = Room::where('is_active', true)
            ->orderByDesc('capacity')
            ->first();

        $todaySchedules = Booking::with(['room', 'user'])
            ->whereIn('status', ['approved', 'pending'])
            ->whereDate('start_time', $selectedDate)
            ->orderBy('start_time')
            ->get();

        $recentBookings = Booking::with(['room', 'user'])
            ->latest()
            ->take(4)
            ->get();

        $rooms = Room::when(! $isAdmin, fn ($q) => $q->where('is_active', true))
            ->with(['bookings' => function ($q) use ($selectedDate) {
                $q->whereIn('status', ['approved', 'pending'])
                    ->whereDate('start_time', $selectedDate)
                    ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        $totalAllBookings = Booking::count();
        $rejectedOrCancelledCount = Booking::whereIn('status', ['rejected', 'cancelled'])->count();
        $utilizationRate = $totalAllBookings > 0
            ? round(($approvedCount / $totalAllBookings) * 100)
            : 0;

        return view('dashboard', compact(
            'selectedDate',
            'totalRoomsCount',
            'todayBookingsCount',
            'pendingCount',
            'approvedCount',
            'chartLabels',
            'chartValues',
            'recommendedRoom',
            'todaySchedules',
            'recentBookings',
            'rooms',
            'utilizationRate',
            'rejectedOrCancelledCount'
        ));
    })->name('dashboard');

    Route::get('/bookings', function (Request $request) {
        if (($request->user()->role ?? null) === 'admin') {
            return redirect()->route('admin.bookings.history');
        }

        return app(BookingController::class)->index($request);
    })->name('bookings.index');

    Route::get('/bookings/create', function (Request $request) {
        if (($request->user()->role ?? null) === 'admin') {
            abort(403, 'Booking manual oleh admin dinonaktifkan.');
        }

        return app(BookingController::class)->create($request);
    })->name('bookings.create');

    Route::post('/bookings', function (Request $request) {
        if (($request->user()->role ?? null) === 'admin') {
            abort(403, 'Booking manual oleh admin dinonaktifkan.');
        }

        return app(BookingController::class)->store($request);
    })->name('bookings.store');

    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');

    Route::patch('/bookings/{booking}/cancel', function (Request $request, Booking $booking) {
        if (($request->user()->role ?? null) === 'admin') {
            abort(403);
        }

        return app(BookingController::class)->cancel($request, $booking);
    })->name('bookings.cancel');
});

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::get('/bookings/history', [BookingController::class, 'history'])->name('admin.bookings.history');
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
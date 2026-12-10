<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {
        Route::resource('rooms', RoomController::class);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $rooms = Room::with(['bookings' => function ($q) use ($selectedDate) {
            $q->whereIn('status', ['pending', 'approved'])
              ->whereDate('start_time', $selectedDate)
              ->orderBy('start_time');
        }])->orderBy('name')->get();

        $activeRoomsCount = Room::where('is_active', true)->count();
        $todayBookingsCount = Booking::whereIn('status', ['pending', 'approved'])
            ->whereDate('start_time', $selectedDate)
            ->count();
        $pendingCount = Booking::where('status', 'pending')->count();

        return view('dashboard', compact(
            'rooms',
            'selectedDate',
            'activeRoomsCount',
            'todayBookingsCount',
            'pendingCount'
        ));
    })->name('dashboard');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::middleware('admin')->group(function () {
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\BookingController as WebBookingController;
use App\Models\User;
use App\Models\Room;
use App\Models\RoomType;
use App\Notifications\LoginNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================================
// PUBLIC GUEST PAGES
// ============================================================

Route::get('/', function () {
    $roomTypes = RoomType::latest()->get();
    $rooms = Room::with('roomType')
        ->whereNotIn('id', function ($query) {
            $query->select('room_id')
                ->from('bookings')
                ->whereNotIn('status', ['cancelled', 'checked_out']);
        })
        ->get();
    return view('guest', compact('roomTypes', 'rooms'));
})->name('welcome');

Route::get('/explore', function () {
    $roomTypes = RoomType::latest()->get();
    $rooms = Room::with('roomType')
        ->whereNotIn('id', function ($query) {
            $query->select('room_id')
                ->from('bookings')
                ->whereNotIn('status', ['cancelled', 'checked_out']);
        })
        ->get();
    return view('guest', compact('roomTypes', 'rooms'));
})->name('guest.explore');

Route::get('/calendar', function () {
    return view('welcome');
})->name('calendar');

Route::get('/booking-success/{booking}', function (\App\Models\Booking $booking) {
    $booking->load('room.roomType');
    return view('booking-success', compact('booking'));
})->name('booking.success');

Route::get('/rooms/{room}/view', function (Room $room) {
    $room->load('roomType');
    return view('room-detail', compact('room'));
})->name('room.view');

// ============================================================
// API ENDPOINTS (for external integration)
// ============================================================

Route::post('/api/register', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'phone' => ['required', 'string', 'max:50'],
        'password' => ['required', 'string', 'min:8'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    \App\Models\Guest::create([
        'full_name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Account registered successfully.',
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 201);
});

Route::post('/api/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Invalid credentials.'],
        ]);
    }

    $token = $user->createToken('auth_token')->plainTextToken;
    $user->notify(new LoginNotification());

    return response()->json([
        'success' => true,
        'message' => 'Login successful.',
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 200);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('api/bookings', BookingController::class)->names([
        'index' => 'api.bookings.index',
        'store' => 'api.bookings.store',
        'show' => 'api.bookings.show',
        'update' => 'api.bookings.update',
        'destroy' => 'api.bookings.destroy',
    ]);

    Route::get('/api/stats', function () {
        $bookings = \App\Models\Booking::whereNotIn('status', ['cancelled', 'checked_out'])
            ->select(['check_in_date', 'check_out_date', 'room_number', 'room_type', 'total_price', 'status'])
            ->get();
        return response()->json([
            'total_bookings' => \App\Models\Booking::whereNotIn('status', ['cancelled', 'checked_out'])->count(),
            'total_users' => \App\Models\User::count(),
            'booked_dates' => $bookings->map(fn($b) => [
                'check_in_date' => $b->check_in_date,
                'check_out_date' => $b->check_out_date,
                'room_number' => $b->room_number,
                'room_type' => $b->room_type,
                'total_price' => $b->total_price,
                'status' => $b->status,
            ]),
        ]);
    });

    Route::get('/api/all-bookings', function () {
        return response()->json(\App\Models\Booking::all());
    });

    Route::get('/api/availability', [BookingController::class, 'availability'])->name('availability');
    Route::get('/api/room-types', function () {
        return response()->json(\App\Models\RoomType::select('id', 'name', 'base_price', 'max_occupancy')->get());
    });
});

// ============================================================
// AUTHENTICATED ROUTES
// ============================================================

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $activeBookingRoomIds = \App\Models\Booking::whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->pluck('room_id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'available')
            ->whereNotIn('id', $activeBookingRoomIds)
            ->count();
        $occupiedRooms = Room::where('status', 'occupied')
            ->orWhere(function($query) use ($activeBookingRoomIds) {
                $query->where('status', 'occupied')
                      ->orWhereIn('id', $activeBookingRoomIds);
            })
            ->distinct()
            ->count('id');
        $activeBookings = \App\Models\Booking::where('user_id', auth()->id())
            ->whereIn('status', ['reserved', 'confirmed', 'checked_in'])
            ->count();
        $upcomingBookings = \App\Models\Booking::where('user_id', auth()->id())
            ->whereIn('status', ['reserved', 'confirmed'])
            ->whereDate('check_in_date', '>=', now()->toDateString())
            ->count();
        $completedBookings = \App\Models\Booking::where('user_id', auth()->id())
            ->where('status', 'checked_out')
            ->count();
        $lastBooking = \App\Models\Booking::where('user_id', auth()->id())
            ->with('room.roomType')
            ->latest()
            ->first();
        $todayBookings = \App\Models\Booking::whereDate('created_at', \Illuminate\Support\Carbon::today())->count();
        $totalRevenue = \App\Models\Booking::where('status', '!=', 'cancelled')->sum('total_price');
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
        $recentBookings = \App\Models\Booking::with('room.roomType')->latest()->take(6)->get();

        return view('dashboard', compact(
            'availableRooms',
            'totalRooms',
            'activeBookings',
            'upcomingBookings',
            'completedBookings',
            'lastBooking',
            'todayBookings',
            'occupiedRooms',
            'occupancyRate',
            'totalRevenue',
            'recentBookings'
        ));
    })->name('dashboard');

    // Booking Wizard (Guest Flow)
    Route::prefix('booking-wizard')->name('booking.wizard.')->group(function () {
        Route::get('welcome', [WebBookingController::class, 'wizardWelcome'])->name('welcome');
        Route::post('welcome', [WebBookingController::class, 'wizardWelcomeStore'])->name('welcome.store');
        Route::get('room', [WebBookingController::class, 'wizardRoom'])->name('room');
        Route::post('room', [WebBookingController::class, 'wizardRoomStore'])->name('room.store');
        Route::get('details', [WebBookingController::class, 'wizardDetails'])->name('details');
        Route::post('details', [WebBookingController::class, 'wizardDetailsStore'])->name('details.store');
        Route::get('confirm', [WebBookingController::class, 'wizardConfirm'])->name('confirm');
        Route::post('confirm', [WebBookingController::class, 'wizardConfirmStore'])->name('confirm.store');
    });

    // Booking Actions (accessible by owner or admin)
    Route::get('bookings/{booking}/receipt', [WebBookingController::class, 'receipt'])->name('bookings.receipt');
    Route::get('bookings/{booking}/receipt.pdf', [WebBookingController::class, 'receiptPdf'])->name('bookings.receipt.pdf');
    Route::post('bookings/{booking}/cancel', [WebBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('bookings/{booking}', [WebBookingController::class, 'show'])->name('bookings.show');
    
    // Client booking view (no OTP required for viewing own bookings)
    Route::get('my-bookings', [WebBookingController::class, 'myBookings'])->name('bookings.my');

    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ============================================================
    // ADMIN ROUTES (Admin Only - OTP Required)
    // ============================================================

    Route::prefix('admin')->name('admin.')->middleware(['admin', 'otp.verified'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::prefix('bookings')->name('bookings.')->group(function () {
            Route::get('/', [AdminController::class, 'bookings'])->name('index');
            Route::get('/stats', [AdminController::class, 'bookingStats'])->name('stats');
        });

        Route::prefix('rooms')->name('rooms.')->group(function () {
            Route::get('/', [AdminController::class, 'rooms'])->name('index');
            Route::get('/stats', [AdminController::class, 'roomStats'])->name('stats');
        });

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminController::class, 'users'])->name('index');
            Route::get('/stats', [AdminController::class, 'userStats'])->name('stats');
        });

        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');

        // Booking Actions (admin only)
        Route::post('bookings/{booking}/approve', [WebBookingController::class, 'approve'])->name('bookings.approve');
        Route::post('bookings/{booking}/reject', [WebBookingController::class, 'reject'])->name('bookings.reject');
        Route::post('bookings/{booking}/check-out', [WebBookingController::class, 'checkOut'])->name('bookings.check-out');
        Route::post('bookings/{booking}/check-in', [WebBookingController::class, 'checkIn'])->name('bookings.check-in');
    });

    // Resource Routes (Admin Only - OTP Required)
    Route::middleware(['admin', 'otp.verified'])->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::resource('room-types', RoomTypeController::class);
        Route::resource('guests', GuestController::class);
        
        // Booking resource routes except show (which is accessible by clients)
        Route::resource('bookings', WebBookingController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';

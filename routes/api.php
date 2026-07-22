<?php

use App\Http\Controllers\Api\BookingController;
use App\Models\User;
use App\Notifications\LoginNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

// Add this directly inside routes/api.php so Postman can access it at /api/login
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user || ! Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Invalid portal credentials.'],
        ]);
    }

    $token = $user->createToken('auth_token')->plainTextToken;

    // 🔐 SEND LOGIN ALERT EMAIL to the authenticated user
    $user->notify(new LoginNotification());

    return response()->json([
        'success' => true,
        'message' => 'Login successful.',
        'access_token' => $token,
        'token_type' => 'Bearer',
    ], 200);
});

// Your protected endpoints group
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('bookings', BookingController::class);
    Route::get('/availability', [BookingController::class, 'availability'])->name('availability');
    Route::get('/room-types', function () {
        return response()->json(\App\Models\RoomType::select('id', 'name', 'base_price', 'max_occupancy')->get());
    });
});

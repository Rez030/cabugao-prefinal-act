<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Booking;
use App\Notifications\BookingCreatedNotification;

$user = User::where('email', 'techytropa@gmail.com')->first();

if (!$user) {
    echo "❌ User not found.\n";
    exit;
}

// Create a test booking record to fire the alert
$booking = $user->bookings()->create([
    'room_number'    => '101',
    'room_type'      => 'Deluxe Suite',
    'check_in_date'  => '2026-08-01',
    'check_out_date' => '2026-08-05',
    'total_price'    => 8500.00,
]);

try {
    $user->notify(new BookingCreatedNotification($booking));
    echo "✅ Booking alert email fired to techytropa@gmail.com!\n";
    echo "   Room:      " . $booking->room_number . " — " . $booking->room_type . "\n";
    echo "   Check-in:  " . $booking->check_in_date . "\n";
    echo "   Check-out: " . $booking->check_out_date . "\n";
    echo "   Price:     ₱" . number_format($booking->total_price, 2) . "\n";
    echo "\nCheck your Gmail inbox now!\n";
} catch (Exception $e) {
    echo "❌ Failed: " . $e->getMessage() . "\n";
}

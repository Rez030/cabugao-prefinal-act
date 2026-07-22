<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Notifications\LoginNotification;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'techytropa@gmail.com')->first();

if ($user) {
    try {
        $user->notify(new LoginNotification());
        echo "✅ Login alert email sent to techytropa@gmail.com!\n";
        echo "Check your Gmail inbox now.\n";
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
} else {
    echo "❌ User not found.\n";
}

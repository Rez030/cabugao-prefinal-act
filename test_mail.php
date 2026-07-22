<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Mail;

try {
    Mail::raw('Test email from Booking System - if you receive this, Gmail SMTP is working!', function($msg) {
        $msg->to('techytropa@gmail.com')->subject('Booking System - SMTP Test');
    });
    echo "SUCCESS: Mail sent successfully to techytropa@gmail.com\n";
} catch (Exception $e) {
    echo "FAILED: " . $e->getMessage() . "\n";
}

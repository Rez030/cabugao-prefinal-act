<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('total_price');
            $table->string('payment_status')->default('unpaid')->after('payment_method');
            $table->decimal('amount_paid', 10, 2)->default(0)->after('payment_status');
            $table->timestamp('payment_date')->nullable()->after('amount_paid');
            $table->string('transaction_id')->nullable()->after('payment_date');
            $table->text('payment_notes')->nullable()->after('transaction_id');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'amount_paid',
                'payment_date',
                'transaction_id',
                'payment_notes',
            ]);
        });
    }
};

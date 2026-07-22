<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'guest_name',
        'guest_count',
        'status',
        'type',
        'special_requests',
        'id_image',
        'reservation_code',
        'room_type',
        'room_number',
        'check_in_date',
        'check_out_date',
        'total_price',
        'payment_method',
        'payment_status',
        'amount_paid',
        'payment_date',
        'transaction_id',
        'payment_notes',
    ];

    protected $casts = [
        'check_in_date'  => 'date',
        'check_out_date' => 'date',
        'total_price'    => 'decimal:2',
        'amount_paid'    => 'decimal:2',
        'payment_date'   => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash'           => 'Cash on Arrival',
            'credit_card'    => 'Credit Card',
            'debit_card'     => 'Debit Card',
            'gcash'          => 'GCash',
            'bank_transfer'  => 'Bank Transfer',
            'maya'           => 'Maya (PayMaya)',
            default          => 'Not specified',
        };
    }

    public function getPaymentStatusBadgeAttribute(): string
    {
        return 'bk-pay-' . ($this->payment_status ?? 'unpaid');
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'walk_in' ? 'Walk-in' : 'Reserve';
    }

    public function getTypeBadgeAttribute(): string
    {
        return $this->type === 'walk_in' ? 'bk-type-walkin' : 'bk-type-reserve';
    }

    public function isWalkIn(): bool
    {
        return $this->type === 'walk_in';
    }

    public function isReserve(): bool
    {
        return $this->type === 'reserve';
    }
}

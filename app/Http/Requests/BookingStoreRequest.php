<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guest_name'       => ['required', 'string', 'max:255'],
            'room_id'          => ['required', 'exists:rooms,id'],
            'guest_count'      => ['required', 'integer', 'min:1'],
            'check_in_date'    => ['required', 'date', 'after_or_equal:today'],
            'check_out_date'   => ['required', 'date', 'after:check_in_date'],
            'status'           => ['nullable', 'in:reserved,pending,confirmed,checked_in,checked_out,cancelled'],
            'type'             => ['nullable', 'in:reserve,walk_in'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
            'payment_method'   => ['nullable', 'in:cash,credit_card,debit_card,gcash,bank_transfer,maya'],
            'amount_paid'      => ['nullable', 'numeric', 'min:0'],
            'transaction_id'   => ['nullable', 'string', 'max:100'],
            'payment_notes'    => ['nullable', 'string', 'max:500'],
        ];
    }
}

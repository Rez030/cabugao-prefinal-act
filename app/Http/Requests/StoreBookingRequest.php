<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Access control checked down the line via Policies
    }

    public function rules(): array
    {
        return [
            'room_type'      => ['required', 'string', 'max:255'],
            'room_number'    => ['required', 'string', 'max:50'],
            'check_in_date'  => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'total_price'    => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'check_in_date.after_or_equal' => 'The check-in date cannot be a past date.',
            'check_out_date.after'         => 'The check-out date must be scheduled after your check-in date.',
        ];
    }
}

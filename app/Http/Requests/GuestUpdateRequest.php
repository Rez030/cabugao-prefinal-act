<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuestUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'max:255'],
            'email' => ['required', 'email', Rule::unique('guests')->ignore($this->route('guest'))],
            'phone' => ['required', 'max:20'],
        ];
    }
}

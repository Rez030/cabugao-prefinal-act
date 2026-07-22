<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Otp extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'code_hash',
        'expires_at',
    ];

    protected $dates = ['expires_at'];

    public function scopeValid($query)
    {
        return $query->where('expires_at', '>', Carbon::now());
    }
}

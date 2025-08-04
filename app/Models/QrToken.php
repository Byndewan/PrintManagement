<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'token', 'expired_at', 'used_at'
    ];

    protected $dates = [
        'expired_at', 'used_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isValid()
    {
        return !$this->used_at && $this->expired_at > now();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reference',
        'amount_paise',
        'currency',
        'selected_program',
        'status',
    ];

    /**
     * Get the user that made this payment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if payment is successful.
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}

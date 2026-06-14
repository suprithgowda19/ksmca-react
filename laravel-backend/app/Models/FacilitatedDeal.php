<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FacilitatedDeal extends Model
{
    use HasFactory;

    protected $table = 'facilitated_deals';

    protected $fillable = [
        'user_id',
        'client_name',
        'deal_value',
        'success_fee_percent',
        'status',
    ];

    /**
     * Get the user linked to this deal.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

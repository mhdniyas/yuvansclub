<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'amount',
        'month',
        'year',
        'payment_date',
        'payment_method',
        'transaction_id',
        'notes',
        'status',
    ];

    /**
     * Get the member that owns the fee.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}

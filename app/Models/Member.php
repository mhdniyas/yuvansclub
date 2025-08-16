<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'mobile',
        'aadhar',
        'date_of_birth',
        'photo',
        'interests',
        'bio',
        'status',
    ];

    /**
     * Get the user that owns the member profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the membership fees for the member.
     */
    public function membershipFees(): HasMany
    {
        return $this->hasMany(MembershipFee::class);
    }

    /**
     * Get pending membership fees.
     */
    public function pendingFees()
    {
        return $this->membershipFees()->where('status', 'pending')->orderBy('year')->orderBy('month');
    }
}

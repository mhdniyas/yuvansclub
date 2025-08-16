<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the member profile associated with the user.
     */
    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /**
     * Check if the user has a specific role.
     */
    public function hasRole($roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    /**
     * Check if the user is an admin (president, secretary, or treasurer).
     */
    public function isAdmin(): bool
    {
        return $this->roles()->where('is_admin', true)->exists();
    }
    
    /**
     * Check if the user's membership is approved.
     */
    public function isApproved(): bool
    {
        // Admin users are always considered approved
        if ($this->isAdmin()) {
            return true;
        }
        
        // Check if the user has a member profile and if it's active
        return $this->member && $this->member->status === 'active';
    }
    
    /**
     * Get user's primary role for display.
     */
    public function getPrimaryRole()
    {
        return $this->roles()->orderBy('is_admin', 'desc')->first();
    }
    
    /**
     * Get role badge color based on role type.
     */
    public function getRoleBadgeColor()
    {
        $role = $this->getPrimaryRole();
        if (!$role) return 'gray';
        
        return match($role->name) {
            'president' => 'purple',
            'secretary' => 'blue', 
            'treasurer' => 'green',
            'vice president' => 'indigo',
            'jointsecretary' => 'cyan',
            'executive' => 'orange',
            default => 'gray'
        };
    }

    /**
     * Get the notifications for the user.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get unread notifications count.
     */
    public function unreadNotificationsCount(): int
    {
        return $this->notifications()->unread()->count();
    }
}

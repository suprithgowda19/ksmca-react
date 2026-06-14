<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $mobile_number
 * @property string|null $category
 * @property string $candidate_category
 * @property string|null $gender
 * @property bool $profile_completed
 * @property bool $is_approved
 * @property int|null $approved_by
 * @property Carbon|null $approved_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name', 
    'email', 
    'password', 
    'mobile_number', 
    'category', 
    'candidate_category', 
    'gender', 
    'profile_completed', 
    'is_approved', 
    'approved_by', 
    'approved_at'
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable, HasRoles;

    public const PORTAL_ROLES = [
        'msme',
        'startup',
        'corporate',
        'sponsor',
        'psu',
        'mentor',
        'advisor',
        'intern',
        'institution',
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
            'two_factor_confirmed_at' => 'datetime',
            'profile_completed' => 'boolean',
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the user's unified profile.
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Get the payments made by the user.
     */
    public function payments()
    {
        return $this->hasMany(UserPayment::class);
    }

    /**
     * Get the deals facilitated for this user.
     */
    public function deals()
    {
        return $this->hasMany(FacilitatedDeal::class);
    }

    /**
     * Check if payment is completed.
     */
    public function hasCompletedPayment(): bool
    {
        return $this->payments()->where('status', 'paid')->exists();
    }
}

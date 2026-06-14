<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_title',
        'profile_image',
        'about_description',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'highlight_one',
        'highlight_two',
        'highlight_three',
        'accordions',
        'profile_data',
    ];

    protected $casts = [
        'accordions' => 'array',
        'profile_data' => 'array',
    ];

    /**
     * Get the user that owns this profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

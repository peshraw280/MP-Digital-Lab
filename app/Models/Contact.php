<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'location_title',
        'location',
        'phone_title',
        'phone',
        'email_title',
        'email',
        'hours_title',
        'hours',
        'social_links',
    ];

    protected $casts = [
        'social_links' => 'array', // automatically decode JSON
    ];
}

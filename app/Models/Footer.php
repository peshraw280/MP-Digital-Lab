<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'logo_text',
        'description',
        'quick_links',
        'services_links',
        'copyright_text'
    ];

    protected $casts = [
        'quick_links' => 'array',
        'services_links' => 'array',
    ];
}

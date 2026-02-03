<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'logo_main',
        'logo_sub',
        'subtitle',
        'description',
        'button_one_text',
        'button_one_link',
        'button_two_text',
        'button_two_link',
    ];
}

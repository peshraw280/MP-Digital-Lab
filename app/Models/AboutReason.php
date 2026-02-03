<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutReason extends Model
{
    protected $fillable = [
        'icon',
        'title',
        'description',
    ];
}

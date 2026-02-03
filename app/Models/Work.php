<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Work extends Model
{
    protected $fillable = [
        'number',     // The order number (01, 02, etc.)
        'title',      // Work title
        'description',// Work description
        'icon',       // FontAwesome icon class
    ];
}

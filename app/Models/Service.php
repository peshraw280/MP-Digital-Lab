<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'icon',
        'title',
        'slug',
        'description',
        'list_items',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'list_items' => 'array',
    ];
}

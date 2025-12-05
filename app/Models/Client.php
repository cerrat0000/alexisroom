<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $guarded = [];
    protected $casts = [
        'birthdate' => 'date',
        'is_verified' => 'boolean',
    ];
}

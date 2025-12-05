<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    protected $guarded = [];
    protected $casts = [
        'available_from' => 'date',
        'is_furnished'   => 'boolean',
        'photos'         => 'array',  // JSON
    ];

    public function owner(){ return $this->belongsTo(Owner::class); }
}

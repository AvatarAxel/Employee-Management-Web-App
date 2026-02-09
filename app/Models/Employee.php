<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'street',
        'street_number',
        'neighborhood',
        'postal_code',
        'city',
        'state',
        'country',
        'department',
        'position',
        'start_date',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
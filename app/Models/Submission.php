<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = [
        'form_id',
        'idempotency_key',
        'email',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DangerZone extends Model
{
    use HasFactory;

    protected $table = 'danger_zones';

    protected $fillable = [

        'name',
        'coordinates'

    ];

    protected $casts = [

        'coordinates' => 'array'

    ];
}
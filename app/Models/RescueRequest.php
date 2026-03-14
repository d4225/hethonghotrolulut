<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RescueRequest extends Model
{
    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
        'personal_status',
        'disaster_status',
        'status',
        'severity',
        'approved',
        'mission_status',
        'rescuer_id'
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function rescuer()
    {
        return $this->belongsTo(User::class, 'rescuer_id');
    }
}

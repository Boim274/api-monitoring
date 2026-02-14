<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'type',
        'message',
        'value',
        'x',
        'y',
        'z',
        'is_alarm',
        'status',
        'logged_at',
    ];

    protected $casts = [
        'value'     => 'float',
        'x'         => 'float',
        'y'         => 'float',
        'z'         => 'float',
        'is_alarm'  => 'boolean',
        'logged_at' => 'datetime',
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }
}


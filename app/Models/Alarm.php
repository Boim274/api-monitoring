<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alarm extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'low_value',
        'high_value',
        'low_text',
        'high_text',
        'is_active',
        'severity'
    ];

    protected $casts = [
        'low_value' => 'float',
        'high_value' => 'float',
        'is_active' => 'boolean',
    ];

    public function sensor()
    {
        return $this->belongsTo(Sensor::class);
    }

    public function logs()
    {
        return $this->hasMany(AlarmLog::class);
    }

    public function sensorLogs()
    {
        return $this->hasMany(
            SensorLog::class,
            'sensor_id',
            'sensor_id'
        );
    }
}

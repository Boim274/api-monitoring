<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlarmLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'alarm_id',
        'value',
        'trigger_type',
        'message',
        'triggered_at',
        'acknowledged',
        'acknowledged_at',
        'acknowledged_by',
    ];

    protected $casts = [
        'value'           => 'float',
        'triggered_at'    => 'datetime',
        'acknowledged'    => 'boolean',
        'acknowledged_at' => 'datetime',
    ];

    public function alarm()
    {
        return $this->belongsTo(Alarm::class);
    }

    public function sensorLog()
    {
        return $this->belongsTo(SensorLog::class);
    }

    public function scopeHigh($query)
    {
        return $query->where('trigger_type', 'high');
    }

    public function scopeLow($query)
    {
        return $query->where('trigger_type', 'low');
    }
}
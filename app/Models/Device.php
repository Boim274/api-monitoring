<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_name',
        'category_id',
        'device_description',
        'serial_number',
        'date_active',
        'status',
        'area_id',
        'mqtt_topic',
        'is_active',
    ];

    protected $casts = [
        'date_active' => 'date',
        'is_active'   => 'boolean',
        'status'      => 'string',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function sensors()
    {
        return $this->hasMany(Sensor::class);
    }
}

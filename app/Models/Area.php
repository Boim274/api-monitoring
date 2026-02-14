<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_code',
        'area_name',
        'area_location',
        'status',
        'date_active',
        'admin_id',
    ];

    protected $casts = [
        'date_active' => 'date',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function devices()
    {
        return $this->hasMany(Device::class);
    }
}


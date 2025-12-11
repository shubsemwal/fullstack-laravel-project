<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable=[
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'taken_by',
        'status',
        'type', 
        'country',
        'ip_info',
    ];
    protected $casts = [
        'ip_info' => 'array',
    ];

    public function takenByUser()
    {
        return $this->belongsTo(User::class, 'taken_by');
    }

    public function getIpCityAttribute()
    {
        return $this->ip_info['city'] ?? null;
    }

    public function getIpStateAttribute()
    {
        return $this->ip_info['region'] ?? null;
    }

    public function getIpCountryAttribute()
    {
        return $this->ip_info['country'] ?? null;
    }
}

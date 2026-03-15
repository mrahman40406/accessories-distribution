<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'rank', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function accessoryIssues()
    {
        return $this->hasMany(AccessoryIssue::class, 'appointment_id');
    }
}
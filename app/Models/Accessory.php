<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'category', 'default_value', 'is_active'];

    protected $casts = [
        'default_value' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function accessoryIssues()
    {
        return $this->hasMany(AccessoryIssue::class, 'accessory_id');
    }
}
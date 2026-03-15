<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessoryIssue extends Model
{
    use HasFactory;

    protected $table = 'accessory_issues';
    
    protected $fillable = [
        'voucher_no',
        'issue_date',
        'accessory_id',
        'division_id',
        'appointment_id',
        'name',
        'tracking_id',
        'quantity',
        'damage_quantity',
        'value',
        'remarks',
        'status'
    ];

    protected $casts = [
        'issue_date' => 'datetime',
        'quantity' => 'integer',
        'damage_quantity' => 'integer',
        'value' => 'decimal:2'
    ];

    // Relationships
    public function accessory()
    {
        return $this->belongsTo(Accessory::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    // Accessors
    public function getFormattedIssueDateAttribute()
    {
        return $this->issue_date->format('d-M-y');
    }

    public function getStatusBadgeAttribute()
    {
        return $this->status === 'repair' ? 
            '<span class="badge badge-warning">Repair</span>' : 
            '<span class="badge badge-success">New</span>';
    }

    // Get current year prefix for voucher
    protected static function getYearPrefix(): string
    {
        return now()->format('y');
    }

    // Get next voucher number
    public static function getNextVoucherNumber()
    {
        $yearPrefix = self::getYearPrefix();

        $vouchers = self::where('voucher_no', 'LIKE', $yearPrefix . '-%')
            ->pluck('voucher_no')
            ->toArray();

        if (empty($vouchers)) {
            return $yearPrefix . '-0001';
        }

        $maxNumber = 0;
        foreach ($vouchers as $voucher) {
            $parts = explode('-', $voucher);
            if (isset($parts[1])) {
                $number = intval($parts[1]);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $nextNumber = $maxNumber + 1;
        return $yearPrefix . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
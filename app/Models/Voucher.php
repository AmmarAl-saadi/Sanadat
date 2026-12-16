<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'user_id',
        'voucher_number',
        'customer_name',
        'voucher_type',
        'description',
        'recipient_name',
        'our_name',
        'date',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(VoucherItem::class);
    }

    public function images()
    {
        return $this->hasMany(VoucherImage::class);
    }

    public function isDone(): bool
    {
        return $this->status === 'done';
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->isDone() ? 'تم العمل عليها' : 'لم يتم العمل عليها';
    }

    public function getVoucherLabelAttribute(): string
    {
        return match ($this->voucher_type) {
            'visit'      => 'سند صيانة',
            'delivery'   => 'سند تسليم',
            'receive'    => 'سند استلام',
            'inspection' => 'كشف موقع',
            default      => 'سند',
        };
    }
}

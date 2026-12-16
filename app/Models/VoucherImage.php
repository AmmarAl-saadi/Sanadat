<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherImage extends Model
{
    protected $fillable = [
        'voucher_id',
        'path',
        'original_name',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoucherItem extends Model
{
    protected $fillable = [
        'voucher_id',
        'item',
        'qty',
        'description',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }
}

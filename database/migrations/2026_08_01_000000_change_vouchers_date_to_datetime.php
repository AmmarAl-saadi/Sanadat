<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->dateTime('date')->change();
        });

        // Backfill: vouchers created before the datetime column existed only
        // stored a date (time 00:00:00). Use their creation timestamp instead.
        $vouchers = DB::table('vouchers')->select('id', 'date', 'created_at')->get();
        foreach ($vouchers as $voucher) {
            $time = date('H:i:s', strtotime((string) $voucher->date));
            if ($time === '00:00:00' && $voucher->created_at) {
                DB::table('vouchers')
                    ->where('id', $voucher->id)
                    ->update(['date' => $voucher->created_at]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('vouchers', function (Blueprint $table) {
            $table->date('date')->change();
        });
    }
};

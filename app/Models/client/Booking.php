<?php

namespace App\Models\client;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $table = 'tbl_booking';
    protected $primaryKey = 'bookingid';
    public $timestamps = false;

    public static function remainingSeats(int $tourId, int $capacity): int
    {
        $reserved = static::where('tourid', $tourId)
            ->whereIn('bookingStatus', ['pending', 'confirmed'])
            ->sum(DB::raw('numAdults + numChildren'));

        return max(0, $capacity - (int) $reserved);
    }

    protected function casts(): array
    {
        return [
            'bookingDate' => 'datetime',
            'numAdults' => 'integer',
            'numChildren' => 'integer',
            'unitPriceAdult' => 'decimal:0',
            'unitPriceChild' => 'decimal:0',
            'totalPrice' => 'decimal:0',
        ];
    }
}

<?php

namespace Modules\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Booking\Database\Factories\SalesFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Booking\Models\Booking;


class sales extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'sales';

    protected $fillable = [];


    public function booking_r(): HasOne
    {
        return $this->HasOne(Booking::class, 'id', 'b_id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }

    // protected static function newFactory(): SalesFactory
    // {
    //     // return SalesFactory::new();
    // }
}

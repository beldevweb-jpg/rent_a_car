<?php

namespace Modules\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Booking\Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\RentACar\Models\car;
use Modules\RentACar\Models\Image;
use Modules\User\Models\User;
use Modules\Booking\Models\sales;


class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'booking';
    protected $fillable = [];

    // protected static function newFactory(): BookingFactory
    // {
    //     // return BookingFactory::new();
    // }

    public function car_r(): HasOne
    {
        return $this->HasOne(car::class, 'id', 'car_id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }

    public function user_r(): HasOne
    {
        return $this->HasOne(user::class, 'id', 'user_id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }

    public function sales_r(): HasOne
    {
        return $this->HasOne(sales::class, 'booking_id', 'id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }


    // public function images()
    // {
    //     return $this->hasMany(Image::class);
    // }


}

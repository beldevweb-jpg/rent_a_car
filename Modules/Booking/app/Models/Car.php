<?php

namespace Modules\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Booking\Database\Factories\CarFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\User\Models\images;

class Car extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'Car';
    protected $fillable = [];

    // protected static function newFactory(): CarFactory
    // {
    //     // return CarFactory::new();
    // }

    public function booking_r(): HasOne
    {

        return $this->hasHasOne(car::class, 'brand', 'id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้

    }

    public function images()
    {
        return $this->hasMany(images::class);  // หรือ hasOne ขึ้นอยู่กับประเภทความสัมพันธ์
    }
}

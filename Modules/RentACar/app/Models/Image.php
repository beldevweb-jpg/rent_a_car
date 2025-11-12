<?php

namespace Modules\RentACar\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    // กำหนดชื่อของตารางที่ใช้
    protected $table = 'images';

    // กำหนดฟิลด์ที่สามารถทำการ Mass Assignment ได้
    protected $fillable = [
        'car_id',
        'user_id',
        'path',
        'qr',
    ];

    // ความสัมพันธ์กับโมเดล car
    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}

<?php

namespace Modules\RentACar\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\RentACar\Database\Factories\RentacarFactory;

class car extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */

     protected $table = 'car';
     protected $fillable = [];

     public function images()
     {
         return $this->hasMany(Image::class, 'car_id'); // car_id คือ foreign key
     }
    // protected static function newFactory(): RentacarFactory
    // {
    //     // return RentacarFactory::new();
    // }
}

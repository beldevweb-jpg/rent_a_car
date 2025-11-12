<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Booking\Models\car;

// use Modules\User\Database\Factories\BasketFactory;

class basket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'basket';
    protected $fillable = [];

    public function car_r(): HasMany
    {
        return $this->hasMany(Car::class, 'id', 'car_id');
    }

    // protected static function newFactory(): BasketFactory
    // {
    //     // return BasketFactory::new();
    // }
}

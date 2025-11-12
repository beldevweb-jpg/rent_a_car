<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\User\Database\Factories\ImagesFactory;

class images extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'images';    
    protected $fillable = [];

    // protected static function newFactory(): ImagesFactory
    // {
    //     // return ImagesFactory::new();
    // }
}

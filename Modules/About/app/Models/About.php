<?php

namespace Modules\About\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\About\Database\Factories\AboutFactory;

class about extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'about';
    protected $fillable = [];

    // protected static function newFactory(): AboutFactory
    // {
    //     // return AboutFactory::new();
    // }
}

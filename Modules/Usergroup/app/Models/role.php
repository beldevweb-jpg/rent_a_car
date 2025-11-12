<?php

namespace Modules\Usergroup\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
// use Modules\Usergroup\Database\Factories\UsergroupFactory;

class role extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'role';
    protected $fillable = [];

    public function user_r(): HasMany
    {
        return $this->hasMany(User::class,'role_id','id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }

    // protected static function newFactory(): UsergroupFactory
    // {
    //     // return UsergroupFactory::new();
    // }
}

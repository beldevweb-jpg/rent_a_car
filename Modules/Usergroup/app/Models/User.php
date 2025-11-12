<?php

namespace Modules\Usergroup\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\User\Models\usergroup;

// use Modules\Usergroup\Database\Factories\UserFactory;

class User extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    public function user_group_r(): HasOne
    {
        return $this->HasOne(usergroup::class,'id','role_id');
        // คีย์หลังคือ localkey ของ table หน้านี้ คีย์ตัวแรกคือ localkey ที่จะเชื่อกับตัวหลัง localkey ของ table หน้านี้
    }

    // protected static function newFactory(): UserFactory
    // {
    //     // return UserFactory::new();
    // }
}

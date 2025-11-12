<?php

namespace Modules\Booking\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Booking\Database\Factories\GuarantorFactory;

class Guarantor extends Model
{
    use HasFactory;

    protected $table = 'guarantor';

    protected $fillable = [    ];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoCode extends Model
{
    protected $connection = 'data';
    protected $table = 'promo_codes';

    const DISCOUNT_TYPE = [
        'PERCENT' => 'PERCENT',
        'FIXED' => 'FIXED',
    ];

    // add fillable
    protected $fillable = [];
    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];
}

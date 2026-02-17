<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $connection = 'data';
    protected $table = 'banners';

    const TYPES = [
        'webview' => 'Web View',
        'whatsApp' => 'Whatsapp',
        'browser' => 'Browser',
        'inApp' => 'In App',
    ];

    // add fillable
    protected $fillable = [];
    // add guaded
    protected $guarded = ['id'];
    // add hidden
    protected $hidden = ['created_at', 'updated_at'];
}

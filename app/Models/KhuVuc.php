<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhuVuc extends Model
{
    //
    protected $table = 'khu_vucs';
    protected $fillable = [
        'ten_khu_vuc',
        'icon',
        'mo_ta',
        'tinh_trang',
    ];
}

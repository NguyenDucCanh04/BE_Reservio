<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonAn extends Model
{
    //
    protected $table = 'mon_ans';
    protected $fillable = [
        'ten_mon_an',
        'mo_ta',
        'don_gia',
        'tinh_trang',
        'hinh_anh',
        'id_loai_mon_an',
        'thoi_gian_che_bien'
    ];
}

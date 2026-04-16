<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoaiMonAn extends Model
{
    //
    protected $table = 'loai_mon_ans';
    protected $fillable = [
        'ten_loai_mon_an',
        'mo_ta',
        'tinh_trang'
    ];
}

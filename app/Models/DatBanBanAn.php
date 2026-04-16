<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatBanBanAn extends Model
{
    //
    protected $table = 'dat_ban_ban_ans';
    protected $fillable = [
        'id_dat_ban',
        'id_ban_an',
        'thoi_gian_den',
        'tinh_trang',
    ];
}

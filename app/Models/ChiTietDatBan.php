<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietDatBan extends Model
{
    //
    protected $table = 'chi_tiet_dat_bans';

    protected $fillable = [
        'id_dat_ban',
        'id_mon_an',
        'so_luong',
        'gia',
        'trang_thai_mon'
    ];
}

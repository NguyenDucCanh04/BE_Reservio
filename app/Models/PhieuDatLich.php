<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhieuDatLich extends Model
{
    //
    protected $table = 'phieu_dat_lichs';
    protected $fillable = [
        'id_admin',
        'ngay_lam',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc'
    ];
}

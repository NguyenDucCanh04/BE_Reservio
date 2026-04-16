<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $table = 'vouchers';
    protected $fillable = [
        'ma_code',
        'ten_coupon',
        'ten_voucher',
        'thoi_gian_bat_dau',
        'thoi_gian_ket_thuc',
        'loai_giam',
        'so_giam_gia',
        'so_tien_toi_da',
        'don_hang_toi_thieu',
        'tinh_trang'
    ];
}

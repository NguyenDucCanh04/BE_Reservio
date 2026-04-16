<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatBan extends Model
{
    protected $table = 'dat_bans';
    protected $fillable = [
        'id_khach_hang',
        'id_khu_vuc',
        'thoi_gian_dat',
        'thoi_gian_den',
        'so_nguoi',
        'yeu_cau_dac_biet',
        'ghi_chu',
        'id_voucher',
        'trang_thai'
    ];

    // public function khachHang()
    // {
    //     return $this->belongsTo(KhachHang::class, 'id_khach_hang');
    // }

    public function khachHang()
    {
        return $this->belongsTo(KhachHang::class, 'id_khach_hang')
            ->select('id', 'ho_va_ten');
    }

    public function khuVuc()
    {
        return $this->belongsTo(KhuVuc::class, 'id_khu_vuc');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'id_voucher');
    }
}

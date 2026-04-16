<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietGioHang extends Model
{
    //
    protected $table = 'chi_tiet_gio_hangs';
    protected $fillable = [
        'id_gio_hang',
        'id_mon_an',
        'gia',
        'so_luong',
    ];

    public function gioHang()
    {
        return $this->belongsTo(GioHang::class, 'id_gio_hang', 'id');
    }

    // (tuỳ chọn) Quan hệ tới món ăn
    public function monAn()
    {
        return $this->belongsTo(MonAn::class, 'id_mon_an', 'id');
    }
}

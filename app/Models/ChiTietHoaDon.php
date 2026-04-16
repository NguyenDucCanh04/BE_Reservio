<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiTietHoaDon extends Model
{
    //
    protected $table = 'chi_tiet_hoa_dons';
    protected $fillable = [
        'id_hoa_don',
        'id_mon_an',
        'so_luong',
        'don_gia',
        'thanh_tien'
    ];

    public function hoaDon()
    {
        return $this->belongsTo(HoaDon::class, 'id_hoa_don');
    }

    public function monAn()
    {
        return $this->belongsTo(MonAn::class, 'id_mon_an');
    }
}

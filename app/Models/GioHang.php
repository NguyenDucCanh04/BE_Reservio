<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GioHang extends Model
{
    //
    protected $table = 'gio_hangs';
    protected $fillable = [
        'booking_token',
        'id_khach_hang',
        'tinh_trang',
    ];

    public function chiTiet()
    {
        return $this->hasMany(ChiTietGioHang::class, 'id_gio_hang', 'id');
    }
}

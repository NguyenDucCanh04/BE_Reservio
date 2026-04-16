<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class HoaDon extends Model
{
    //


    protected $table = 'hoa_dons';

    protected $fillable = [
        'ma_hoa_don',
        'id_dat_ban',
        'ngay_dat',
        'tien_thuc_nhan',
        'tong_tien',
        'giam_gia',
        'phuong_thuc_thanh_toan',
        'is_thanh_toan',
        'id_voucher',
    ];

    // Mối quan hệ với Đặt Bàn
    public function datBan()
    {
        return $this->belongsTo(DatBan::class, 'id_dat_ban');
    }

    // Mối quan hệ với Voucher
    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'id_voucher');
    }

    // Mối quan hệ với Chi tiết hóa đơn
    public function chiTietHoaDons()
    {
        return $this->hasMany(ChiTietHoaDon::class, 'id_hoa_don');
    }
}

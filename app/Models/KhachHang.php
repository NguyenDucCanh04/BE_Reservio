<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class KhachHang extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
    protected $table = 'khach_hangs';
    protected $fillable = [
        'email',
        'ho_va_ten',
        'password',
        'so_dien_thoai',
        'tinh_trang',
        'avatar',
        'ngay_sinh',
        'dia_chi',
        'facebook_id',
        'google_id'
    ];
}

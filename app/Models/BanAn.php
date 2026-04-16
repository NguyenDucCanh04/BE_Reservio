<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BanAn extends Model
{
    protected $table = 'ban_ans';
    protected $fillable = [
        'so_ban',
        'suc_chua',
        'tinh_trang',
        'id_khu_vuc',
    ];
}



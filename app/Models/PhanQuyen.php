<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhanQuyen extends Model
{
    //
    protected $table = 'phan_quyens';
    protected $fillable = [
        'id_chuc_vu', // Liên kết với bảng chuc_vus
        'id_chuc_nang'
    ];
}

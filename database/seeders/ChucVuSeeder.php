<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChucVuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('chuc_vus')->delete();

        DB::table('chuc_vus')->insert([
            ['ten_chuc_vu' => 'Giám đốc nhà hàng', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Quản lý nhà hàng', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Bếp trưởng', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Bếp phó', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Tổ trưởng phục vụ', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Nhân viên phục vụ', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Nhân viên lễ tân', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Thu ngân', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Pha chế', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Phụ bếp', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Tạp vụ', 'tinh_trang' => 1],
            ['ten_chuc_vu' => 'Bảo vệ', 'tinh_trang' => 1],
        ]);
    }
}

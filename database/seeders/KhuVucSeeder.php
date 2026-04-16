<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhuVucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('khu_vucs')->delete();


        DB::table('khu_vucs')->insert([
            ['ten_khu_vuc' => 'Khu vực chính', 'mo_ta' => 'Khu vực chính của nhà hàng', 'icon' => 'fas fa-utensils', 'tinh_trang' => 1],
            ['ten_khu_vuc' => 'Ngoài trời', 'mo_ta' => 'Khu vực ngoài trời thoáng mát', 'icon' => 'fas fa-umbrella-beach', 'tinh_trang' => 1],
            ['ten_khu_vuc' => 'VIP', 'mo_ta' => 'Khu vực VIP sang trọng', 'icon' => 'fas fa-crown', 'tinh_trang' => 1],
            ['ten_khu_vuc' => 'Riêng tư', 'mo_ta' => 'Khu vực riêng tư cho các buổi họp mặt', 'icon' => 'fas fa-door-closed', 'tinh_trang' => 1],
            ['ten_khu_vuc' => 'Gia đình', 'mo_ta' => 'Khu vực dành cho gia đình', 'icon' => 'fas fa-glass-martini-alt', 'tinh_trang' => 1],
            ['ten_khu_vuc' => 'Nhóm nhỏ', 'mo_ta' => 'Khu vực dành cho nhóm nhỏ bạn bè', 'icon' => 'fas fa-window-maximize', 'tinh_trang' => 1]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ChucNangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        $now = Carbon::now();

        DB::table('chuc_nangs')->insert([
            ['ten_chuc_nang' => 'Dashboard'],
            ['ten_chuc_nang' => 'Nhân viên'],
            ['ten_chuc_nang' => 'Khách hàng'],
            ['ten_chuc_nang' => 'Đăng ký Lịch làm'],
            ['ten_chuc_nang' => 'Quản lý Lịch làm'],
            ['ten_chuc_nang' => 'Món ăn'],
            ['ten_chuc_nang' => 'Hóa đơn'],
            ['ten_chuc_nang' => 'Đặt bàn'],
            ['ten_chuc_nang' => 'Voucher'],
            ['ten_chuc_nang' => 'Phân quyền'],
            ['ten_chuc_nang' => 'Doanh thu'],
            ['ten_chuc_nang' => 'Thống kê'],
        ]);
    }
}

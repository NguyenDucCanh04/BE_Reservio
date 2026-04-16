<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VoucherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('vouchers')->insert([
                'ma_code' => 'VC' . strtoupper(Str::random(6)), // mã code ngẫu nhiên
                'thoi_gian_bat_dau' => Carbon::now(),
                'thoi_gian_ket_thuc' => Carbon::now()->addDays(rand(7, 30)),
                'loai_giam' => rand(1, 2), // 1 = %, 2 = số tiền
                'so_giam_gia' => rand(5, 50), // 5% - 50% hoặc 5k - 50k
                'so_tien_toi_da' => rand(20000, 100000), // 20k - 100k
                'don_hang_toi_thieu' => rand(100000, 500000), // 100k - 500k
                'tinh_trang' => rand(0, 1), // 0 = hết hạn/tạm khóa, 1 = hoạt động
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}

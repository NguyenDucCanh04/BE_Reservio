<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoaiMonAnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('loai_mon_ans')->delete();

        // DB::table('loai_mon_ans')->truncate();

        DB::table('loai_mon_ans')->insert([
            ['ten_loai_mon_an' => 'Món khai vị', 'mo_ta' => 'Món khai vị', 'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['ten_loai_mon_an' => 'Món chính',    'mo_ta' => 'Món chính',    'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['ten_loai_mon_an' => 'Món tráng miệng',  'mo_ta' => 'Món tráng miệng', 'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['ten_loai_mon_an' => 'Nước uống',  'mo_ta' => 'Nhiều loại nước uống',    'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
            // ['ten_loai_mon_an' => 'Combo món', 'mo_ta' => 'combo ngon bổ rẻ',  'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
            // ['ten_loai_mon_an' => 'buffer',  'mo_ta' => 'ăn thoải mái vói buffer ',   'tinh_trang' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

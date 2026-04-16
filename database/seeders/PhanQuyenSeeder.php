<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhanQuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run()
    {
        $phanQuyenData = [
            // 1. Giám đốc nhà hàng: tất cả chức năng
            1 => range(1, 12),

            // 2. Quản lý nhà hàng
            2 => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],

            // 3. Bếp trưởng
            3 => [1, 4, 7],

            // 4. Bếp phó
            4 => [1, 4],

            // 5. Tổ trưởng phục vụ
            5 => [1, 6, 7],

            // 6. Nhân viên phục vụ
            6 => [1, 6],

            // 7. Nhân viên lễ tân
            7 => [1, 3, 6],

            // 8. Thu ngân
            8 => [1, 5, 8, 11],

            // 9. Pha chế
            9 => [1, 4],

            // 10. Phụ bếp
            10 => [1, 4],

            // 11. Tạp vụ
            11 => [1],

            // 12. Bảo vệ
            12 => [1],
        ];

        foreach ($phanQuyenData as $idChucVu => $listChucNang) {
            foreach ($listChucNang as $idChucNang) {
                DB::table('phan_quyens')->insert([
                    'id_chuc_vu' => $idChucVu,
                    'id_chuc_nang' => $idChucNang
                ]);
            }
        }
    }
}

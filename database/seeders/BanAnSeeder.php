<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BanAnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('ban_ans')->delete();


        DB::table('ban_ans')->insert([
            ['so_ban' => 'A1', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'A2', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'B1', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'B2', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'VIP1', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'VIP2', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'R1', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'R2', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'G1', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'G2', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'N1', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'N2', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            //thêm 10 bàn nữa
            ['so_ban' => 'A3', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'A4', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'B3', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'B4', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'VIP3', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'VIP4', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'R3', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'R4', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'G3', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'G4', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'N3', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'N4', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'A5', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'A6', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'B5', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'B6', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'VIP5', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'VIP6', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'R5', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'R6', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'G5', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'G6', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'N5', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'N6', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'A7', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'A8', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'B7', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'B8', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'VIP7', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'VIP8', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'R7', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'R8', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'G7', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'G8', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
            ['so_ban' => 'N7', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'N8', 'suc_chua' => 3, 'tinh_trang' => 1, 'id_khu_vuc' => 6],
            ['so_ban' => 'A9', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'A10', 'suc_chua' => 4, 'tinh_trang' => 1, 'id_khu_vuc' => 1],
            ['so_ban' => 'B9', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'B10', 'suc_chua' => 6, 'tinh_trang' => 1, 'id_khu_vuc' => 2],
            ['so_ban' => 'VIP9', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'VIP10', 'suc_chua' => 8, 'tinh_trang' => 1, 'id_khu_vuc' => 3],
            ['so_ban' => 'R9', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'R10', 'suc_chua' => 2, 'tinh_trang' => 1, 'id_khu_vuc' => 4],
            ['so_ban' => 'G9', 'suc_chua' => 10, 'tinh_trang' => 1, 'id_khu_vuc' => 5],
        ]);
    }
}

        // 'so_ban',
        // 'suc_chua',
        // 'tinh_trang',
        // 'id_khu_vuc',
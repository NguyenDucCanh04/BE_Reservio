<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MonAnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('mon_ans')->delete();

        $now = now();

        // id_loai_mon_an:
        //   1 = Món khai vị
        //   2 = Món chính
        //   3 = Món tráng miệng
        //   4 = Nước uống

        $monAns = [

            // ==================== MÓN KHAI VỊ (id_loai_mon_an = 1) ====================
            [
                'ten_mon_an'        => 'Gỏi cuốn tôm thịt',
                'mo_ta'             => 'Gỏi cuốn tươi với tôm, thịt heo, bún, rau sống và nước chấm tương hoisin đặc trưng.',
                'don_gia'           => 45000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1607330289024-1535c6b4e1c1?w=600',
                'id_loai_mon_an'    => 1,
                'thoi_gian_che_bien'=> 10,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Chả giò chiên giòn',
                'mo_ta'             => 'Chả giò nhân thịt, nấm mèo, miến, cà rốt chiên vàng giòn, ăn kèm rau sống và nước chấm chua ngọt.',
                'don_gia'           => 55000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1548943487-a2e4e43b4853?w=600',
                'id_loai_mon_an'    => 1,
                'thoi_gian_che_bien'=> 15,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Súp cua bắp',
                'mo_ta'             => 'Súp cua tươi ngon với bắp non, trứng gà, gừng tươi – hương vị thanh mát, thơm béo.',
                'don_gia'           => 60000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=600',
                'id_loai_mon_an'    => 1,
                'thoi_gian_che_bien'=> 12,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Gỏi ngó sen tôm thịt',
                'mo_ta'             => 'Gỏi ngó sen giòn sần sật, kết hợp tôm sú và thịt heo luộc, rắc đậu phộng rang, ăn kèm bánh phồng tôm.',
                'don_gia'           => 75000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
                'id_loai_mon_an'    => 1,
                'thoi_gian_che_bien'=> 15,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Đậu hũ chiên sả ớt',
                'mo_ta'             => 'Đậu hũ non chiên vàng, xào cùng sả, ớt, hành lá – món khai vị chay hấp dẫn, thơm lừng.',
                'don_gia'           => 40000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1515543904379-3d757afe72e4?w=600',
                'id_loai_mon_an'    => 1,
                'thoi_gian_che_bien'=> 10,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // ==================== MÓN CHÍNH (id_loai_mon_an = 2) ====================
            [
                'ten_mon_an'        => 'Cơm tấm sườn bì chả',
                'mo_ta'             => 'Cơm tấm chính hiệu với sườn nướng than hoa, bì heo, chả trứng hấp, dưa leo, cà chua và nước mắm pha đặc trưng.',
                'don_gia'           => 85000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1585032226651-759b368d7246?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 20,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Phở bò tái chín',
                'mo_ta'             => 'Phở bò truyền thống với nước dùng hầm xương 12 tiếng, thịt bò tái chín mềm, bánh phở tươi, rau thơm và tương hoisin.',
                'don_gia'           => 80000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1582878826629-29b7ad1cdc43?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 15,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Bò lúc lắc',
                'mo_ta'             => 'Thịt bò phi lê xào lúc lắc với hành tây, ớt chuông, sốt oyster, ăn kèm cơm chiên bơ hoặc cơm trắng.',
                'don_gia'           => 135000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 20,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Cá điêu hồng hấp xì dầu',
                'mo_ta'             => 'Cá điêu hồng tươi hấp mềm với gừng, hành lá, sốt xì dầu nhẹ, rưới dầu nóng thơm – món hải sản thanh đạm.',
                'don_gia'           => 180000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1559847844-5315695dadae?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 25,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Gà nướng mật ong',
                'mo_ta'             => 'Gà ta nướng nguyên con với mật ong, xả, tỏi, ăn kèm cơm chiên hay bánh mì – da giòn, thịt ngọt đậm đà.',
                'don_gia'           => 220000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1598103442097-8b74394b95c8?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 35,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Lẩu thái hải sản',
                'mo_ta'             => 'Lẩu thái chua cay với tôm, mực, nghêu, nấm, rau đủ loại – nước lẩu đậm vị, thơm sả chanh.',
                'don_gia'           => 320000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1569050467447-ce54b3bbc37d?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 30,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Bún bò Huế',
                'mo_ta'             => 'Bún bò đặc sản Huế với nước dùng sả cay đậm đà, chả cua, giò heo, huyết – đậm chất miền Trung.',
                'don_gia'           => 75000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1617093727343-374698b1b08d?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 15,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Tôm hùm nướng phô mai',
                'mo_ta'             => 'Tôm hùm Bình Ba nướng phủ phô mai béo thơm – món cao cấp sang trọng dành cho thực khách sành điệu.',
                'don_gia'           => 450000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=600',
                'id_loai_mon_an'    => 2,
                'thoi_gian_che_bien'=> 30,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // ==================== MÓN TRÁNG MIỆNG (id_loai_mon_an = 3) ====================
            [
                'ten_mon_an'        => 'Bánh flan caramel',
                'mo_ta'             => 'Bánh flan mềm mịn với lớp caramel vàng óng, thơm mùi vani – tráng miệng nhẹ nhàng sau bữa ăn.',
                'don_gia'           => 35000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600',
                'id_loai_mon_an'    => 3,
                'thoi_gian_che_bien'=> 5,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Chè thái dừa tươi',
                'mo_ta'             => 'Chè thái với nước dừa, thạch trái cây, hạt lựu, đậu, nước cốt dừa béo – giải nhiệt ngọt mát.',
                'don_gia'           => 45000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?w=600',
                'id_loai_mon_an'    => 3,
                'thoi_gian_che_bien'=> 5,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Kem dừa trái cây',
                'mo_ta'             => 'Kem dừa tươi ăn trong trái dừa non, phủ trái cây theo mùa, hạt lựu và dừa sợi – thanh mát và đẹp mắt.',
                'don_gia'           => 55000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?w=600',
                'id_loai_mon_an'    => 3,
                'thoi_gian_che_bien'=> 5,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],

            // ==================== NƯỚC UỐNG (id_loai_mon_an = 4) ====================
            [
                'ten_mon_an'        => 'Nước ép cam tươi',
                'mo_ta'             => 'Cam tươi nguyên chất ép lạnh – giàu vitamin C, thanh mát và tươi ngon, phục vụ ngay khi gọi.',
                'don_gia'           => 35000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=600',
                'id_loai_mon_an'    => 4,
                'thoi_gian_che_bien'=> 5,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Trà đá chanh tươi',
                'mo_ta'             => 'Trà xanh pha lạnh với chanh vàng tươi, đường cát, đá viên – quốc hồn quốc túy của bữa ăn Việt.',
                'don_gia'           => 20000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600',
                'id_loai_mon_an'    => 4,
                'thoi_gian_che_bien'=> 3,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Sinh tố bơ sữa tươi',
                'mo_ta'             => 'Bơ Đắk Lắk chín mướt xay nhuyễn cùng sữa đặc và đá – thức uống béo mịn, đậm đà.',
                'don_gia'           => 45000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1553530666-ba11a7da3888?w=600',
                'id_loai_mon_an'    => 4,
                'thoi_gian_che_bien'=> 5,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'ten_mon_an'        => 'Bia Tiger lon',
                'mo_ta'             => 'Bia Tiger lon 330ml ướp lạnh – thức uống giải khát phổ biến cho bữa ăn nhóm.',
                'don_gia'           => 30000,
                'tinh_trang'        => 1,
                'hinh_anh'          => 'https://images.unsplash.com/photo-1618183479302-1e0aa382c36b?w=600',
                'id_loai_mon_an'    => 4,
                'thoi_gian_che_bien'=> 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];

        DB::table('mon_ans')->insert($monAns);
    }
}

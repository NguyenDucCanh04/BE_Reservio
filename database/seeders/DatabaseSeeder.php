<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\ChucVuSeeder;
use Database\Seeders\ChucNangSeeder;
use Database\Seeders\PhanQuyenSeeder;
use Database\Seeders\BanAnSeeder;
use Database\Seeders\LoaiMonAnSeeder;
use Database\Seeders\MonAnSeeder;
use Database\Seeders\NhanVienSeeder;
use Database\Seeders\KhachHangSeeder;
use Database\Seeders\HoaDonSeeder;
use Database\Seeders\ChiTietHoaDonSeeder;
use Database\Seeders\AdminSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            ChucVuSeeder::class,
            ChucNangSeeder::class,
            PhanQuyenSeeder::class,
            AdminSeeder::class,
            KhuVucSeeder::class,
            BanAnSeeder::class,
            LoaiMonAnSeeder::class,
            MonAnSeeder::class,
            VoucherSeeder::class
            // LoaiMonAnSeeder::class,
            // MonAnSeeder::class,
            // NhanVienSeeder::class,
            // KhachHangSeeder::class,
            // HoaDonSeeder::class,
            // ChiTietHoaDonSeeder::class,
        ]);
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}

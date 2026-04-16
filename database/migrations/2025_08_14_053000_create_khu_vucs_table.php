<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('khu_vucs', function (Blueprint $table) {
            $table->id();
            $table->string('ten_khu_vuc'); // Tên khu vực, ví dụ: "Khu vực chính", "Ngoài trời", "VIP"
            $table->string('mo_ta')->nullable(); // Mô tả khu vực, có thể để trống
            $table->string('icon')->nullable(); // Mô tả khu vực, có thể để trống
            $table->integer('tinh_trang')->default(1); // 1: Hoạt động, 2: Bảo trì, 3: Đóng cửa
            // Thêm các trường khác nếu cần thiết, ví dụ: vị trí, diện tích, v.v.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khu_vucs');
    }
};

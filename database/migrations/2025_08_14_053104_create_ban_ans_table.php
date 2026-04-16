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
        Schema::create('ban_ans', function (Blueprint $table) {
            $table->id();
            $table->string('so_ban'); // Ví dụ: A1, B5, VIP1
            $table->integer('suc_chua');
            $table->unsignedBigInteger('id_khu_vuc');
            // 1: Khu vực chính, 2: Ngoài trời, 3: VIP
            // 4: Riêng tư, 5: Gia đình, 6: Nhóm nhỏ
            $table->string('ghi_chu')->nullable(); // Ghi chú về vị trí hoặc đặc điểm của bàn
            $table->integer('tinh_trang')->default(1); // 1: Trống, 2: Đã đặt, 3: Đang sử dụng, 4: hỏng
            $table->timestamps();

            $table->foreign('id_khu_vuc')->references('id')->on('khu_vucs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ban_ans');
    }
};

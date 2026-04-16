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
        Schema::create('loai_mon_ans', function (Blueprint $table) {
            $table->id(); // ID của loại món ăn// Mã loại món ăn (1: Khai vị, 2: Món chính, 3: Tráng miệng, 4: Nước uống, 5: buffet, 6: combo)
            $table->string('ten_loai_mon_an')->unique(); // Tên loại món ăn
            $table->string('mo_ta')->nullable(); // Mô tả về loại món ăn
            $table->integer('tinh_trang')->default(1); // 1: Còn bán, 2: Ngừng bán
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loai_mon_ans');
    }
};

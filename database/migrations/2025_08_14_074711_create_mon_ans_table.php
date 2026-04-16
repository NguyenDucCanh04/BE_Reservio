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
        Schema::create('mon_ans', function (Blueprint $table) {
            $table->id();
            $table->string('ten_mon_an')->unique(); // Tên món ăn
            $table->string('mo_ta')->nullable(); // Mô tả về món ăn
            $table->double('don_gia'); // Đơn giá của món ăn
            $table->integer('tinh_trang')->default(1); // 1: Còn bán, 2: Ngừng bán
            $table->string('hinh_anh')->nullable(); // Đường dẫn đến hình ảnh của món ăn
            $table->unsignedBigInteger('id_loai_mon_an')->nullable(); // Liên kết với bảng loại món ăn  1: Khai vị, 2: Món chính, 3: Tráng miệng, 4: Nước uống
            $table->integer('thoi_gian_che_bien')->nullable(); // Thời gian chế biến món ăn (phút)
            $table->timestamps();
            $table->foreign('id_loai_mon_an')->references('id')->on('loai_mon_ans')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mon_ans');
    }
};

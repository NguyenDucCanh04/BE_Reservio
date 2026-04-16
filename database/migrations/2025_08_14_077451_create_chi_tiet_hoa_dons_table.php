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
        Schema::create('chi_tiet_hoa_dons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_hoa_don'); // Liên kết với bảng hoa_dons
            $table->unsignedBigInteger('id_mon_an'); // Liên kết với bảng mon_ans
            $table->integer('so_luong'); // Số lượng món ăn
            $table->double('don_gia'); // Đơn giá của món ăn
            $table->double('thanh_tien'); // Thành tiền = so_luong * don_gia
            $table->timestamps();

            $table->foreign('id_hoa_don')->references('id')->on('hoa_dons')->onDelete('cascade');
            $table->foreign('id_mon_an')->references('id')->on('mon_ans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_hoa_dons');
    }
};

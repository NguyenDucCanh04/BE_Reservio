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
        Schema::create('dat_bans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_khach_hang')->nullable();
            $table->unsignedBigInteger('id_khu_vuc');
            $table->dateTime('thoi_gian_den');
            $table->dateTime('thoi_gian_dat');
            $table->integer('so_nguoi')->default(1);
            $table->string('yeu_cau_dac_biet')->nullable();
            $table->string('ghi_chu')->nullable();
            $table->unsignedBigInteger('id_voucher')->nullable();
            $table->integer('trang_thai')->default(0); // 0: Chờ xác nhận, 1: Đã xác nhận, 2: Đã đến, 3: Đã hoàn thành,4: Đã hủy,
            $table->timestamps();
            $table->foreign('id_khach_hang')->references('id')->on('khach_hangs')->onDelete('set null');
            $table->foreign('id_khu_vuc')->references('id')->on('khu_vucs')->onDelete('cascade');
            $table->foreign('id_voucher')->references('id')->on('vouchers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_bans');
    }
};

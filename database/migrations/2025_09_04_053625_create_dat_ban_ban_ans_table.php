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
        Schema::create('dat_ban_ban_ans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_dat_ban');
            $table->unsignedBigInteger('id_ban_an');
            $table->dateTime('thoi_gian_den');
            $table->foreign('id_dat_ban')->references('id')->on('dat_bans')->onDelete('cascade');
            $table->foreign('id_ban_an')->references('id')->on('ban_ans')->onDelete('cascade');

            $table->integer('tinh_trang')->default(0); // 0: Chưa sử dụng, 1: Đã sử dụng
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dat_ban_ban_ans');
    }
};

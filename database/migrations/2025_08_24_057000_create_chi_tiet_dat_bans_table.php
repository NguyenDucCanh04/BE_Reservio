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
        Schema::create('chi_tiet_dat_bans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_dat_ban');
            $table->unsignedBigInteger('id_mon_an');
            $table->integer('so_luong');
            $table->decimal('gia', 10, 2);
            $table->tinyInteger('trang_thai_mon')->default(0); //0: chưa chế biên, 1: Bắt đầu, 2: hoàn thành
            $table->timestamps();
            $table->foreign('id_dat_ban')->references('id')->on('dat_bans')->onDelete('cascade');
            $table->foreign('id_mon_an')->references('id')->on('mon_ans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_dat_bans');
    }
};

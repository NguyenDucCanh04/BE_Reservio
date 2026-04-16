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
        Schema::create('phieu_dat_lichs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_admin');
            $table->date('ngay_lam');
            $table->time('thoi_gian_bat_dau');
            $table->time('thoi_gian_Ket_thuc');
            $table->timestamps();

            $table->foreign('id_admin')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_dat_liches');
    }
};

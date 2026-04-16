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
        Schema::create('chi_tiet_gio_hangs', function (Blueprint $table) {
            $table->id();

            // FK tới bảng gio_hangs
            $table->unsignedBigInteger('id_gio_hang');
            $table->unsignedBigInteger('id_mon_an');

            $table->integer('so_luong')->default(1);
            $table->timestamps();
            $table->decimal('gia', 10, 2);
            // Khóa ngoại
            $table->foreign('id_gio_hang')
                ->references('id')->on('gio_hangs')
                ->onDelete('cascade');

            $table->foreign('id_mon_an')
                ->references('id')->on('mon_ans')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_gio_hangs');
    }
};

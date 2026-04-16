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
        Schema::create('hoa_dons', function (Blueprint $table) {
            $table->id();
            $table->string('ma_hoa_don')->unique();
            $table->unsignedBigInteger('id_dat_ban');
            $table->dateTime('ngay_dat')->nullable();                // cho phép null khi mới tạo
            $table->integer('tien_thuc_nhan')->nullable();           // số tiền khách đưa
            $table->integer('tien_khach_tra')->nullable();           // số tiền khách đưa
            $table->double('tong_tien')->default(0);                 // mặc định 0
            $table->integer('giam_gia')->default(0)->nullable();     // có thể null hoặc mặc định 0
            $table->integer('phuong_thuc_thanh_toan')->nullable();   // 1: Tiền mặt, 2: Thẻ, 3: Ví
            $table->integer('is_thanh_toan')->default(0);            // 0: chưa thanh toán, 1: đã thanh toán
            $table->unsignedBigInteger('id_voucher')->nullable();
            $table->timestamps();

            $table->foreign('id_dat_ban')
                ->references('id')
                ->on('dat_bans')
                ->onDelete('cascade');

            $table->foreign('id_voucher')
                ->references('id')
                ->on('vouchers')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoa_dons');
    }
};

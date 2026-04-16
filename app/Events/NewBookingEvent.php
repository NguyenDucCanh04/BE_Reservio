<?php

namespace App\Events;

use App\Models\DatBan;
use App\Models\KhachHang;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

// class c implements ShouldBroadcast
class NewBookingEvent implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public $datBan;
    public $KhachHang;

    public function __construct(DatBan $datBan, KhachHang $khachHang)
    {
        $this->datBan = $datBan;
        $this->KhachHang = $khachHang;
    }

    public function broadcastOn()
    {
        return new Channel('dat-ban-channel');
    }

    public function broadcastAs()
    {
        return 'NewBookingEvent';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->datBan->id,
            'ten_khach_hang' => $this->KhachHang->ho_va_ten,
            'so_dien_thoai' => $this->KhachHang->so_dien_thoai,
            'so_nguoi' => $this->datBan->so_nguoi,
            'trang_thai' => $this->datBan->trang_thai,
            'thoi_gian_den' => $this->datBan->thoi_gian_den,
            'yeu_cau_dac_biet' => $this->datBan->yeu_cau_dac_biet,
        ];
    }
}

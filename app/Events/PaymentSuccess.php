<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class PaymentSuccess implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public $maHoaDon;
    public $soTien;
    public $isThanhToan;

    public function __construct($maHoaDon, $soTien, $isThanhToan)
    {
        $this->maHoaDon    = $maHoaDon;
        $this->soTien      = $soTien;
        $this->isThanhToan = $isThanhToan;
    }

    public function broadcastWith()
    {
        return [
            'ma_hoa_don'    => $this->maHoaDon,
            'so_tien'       => $this->soTien,
            'is_thanh_toan' => $this->isThanhToan,
            'message'       => 'Thanh toán thành công',
        ];
    }

    public function broadcastOn()
    {
        return new Channel('my-channel'); // FE đang subscribe kênh này
    }

    public function broadcastAs()
    {
        return 'my-event'; // FE đang bind event này
    }
}

<?php

namespace App\Http\Controllers;

use App\Events\PaymentSuccess;
use App\Jobs\SendMail;
use App\Models\DatBan;
use App\Models\HoaDon;
use App\Models\KhachHang;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TaiChinhController extends Controller
{
    public function test()
    {
        // event(new PaymentSuccess('hello world'));
        return response()->json('ấd');
    }
    //
    public function getGiaoDich()
    {
        try {
            Log::info("Bắt đầu giao dịch tự động " . Carbon::now());

            $client = new \GuzzleHttp\Client([
                'base_uri' => 'https://my.sepay.vn',
                'headers' => [
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer 9YVFWMNKKABLD71KVRZMP1RSENDOIC2IZAOJ2UJE0RJEC3K8SQF6HGZHURWQQCH3',
                ]
            ]);

            $res = $client->get('/userapi/transactions/list');
            $data = json_decode($res->getBody()->getContents(), true);

            return response()->json([
                'success' => true,
                'data'    => $data
            ]);
        } catch (\Exception $e) {
            Log::error("Lỗi khi gọi API giao dịch: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể lấy giao dịch',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function xuLyGiaoDich()
    {
        // event(new PaymentSuccess(
        //     'DHe8d1dce5cb05493a9af94ee578e19c34',
        //     2000,
        //     1
        // ));
        // return;
        $res  = $this->getGiaoDich();
        $data = $res->getData(true);

        if (!empty($data['data']['transactions'])) {
            foreach ($data['data']['transactions'] as $tran) {

                // Regex chuẩn để bắt mã hóa đơn dạng DH + UUID (36 ký tự)
                if (preg_match('/(DH[0-9a-fA-F\-]{32})/', $tran['transaction_content'], $matches)) {
                    $maHoaDon = $matches[1];
                    $soTien   = (float)$tran['amount_in'];

                    Log::info("Tìm thấy mã hóa đơn từ giao dịch: $maHoaDon | Số tiền: $soTien");

                    // Tìm hóa đơn trong DB
                    $hoaDon = HoaDon::where('ma_hoa_don', $maHoaDon)->first();

                    if (!$hoaDon) {
                        Log::warning("❌ Không tìm thấy hóa đơn: $maHoaDon");
                        continue;
                    }

                    // Nếu hóa đơn chưa thanh toán và số tiền đủ
                    if ($hoaDon->is_thanh_toan == 0 && $soTien >= $hoaDon->tien_thuc_nhan) {
                        $hoaDon->update([
                            'is_thanh_toan'          => 1,
                            'tien_khach_tra'         => $soTien,
                            'ngay_dat'               => now(),
                            'phuong_thuc_thanh_toan' => 3, // 3 = Ví điện tử
                        ]);

                        Log::info("✅ Cập nhật thanh toán thành công cho hóa đơn: $maHoaDon");

                        event(new PaymentSuccess(
                            $hoaDon->ma_hoa_don,
                            $soTien,
                            1
                        ));
                        $datban = DatBan::where('id', $hoaDon->id_dat_ban)
                            ->update(['trang_thai' => 4]);


                        try {
                            $khachHang = KhachHang::find($datban->id_khach_hang);
                        } catch (\Exception $e) {
                            Log::error("Lỗi khi tìm khách hàng cho hóa đơn $maHoaDon: " . $e->getMessage());
                            continue; // Bỏ qua giao dịch này nếu có lỗi
                        }

                        $mail['ma_hoa_don'] = $hoaDon->ma_hoa_don;
                        $mail['ngay_dat'] = $hoaDon->ngay_dat;
                        $mail['tong_tien'] = $hoaDon->tong_tien;
                        $mail['giam_gia'] = $hoaDon->giam_gia;
                        $mail['tien_thuc_nhan'] = $hoaDon->tien_thuc_nhan;
                        $mail['tien_khach_tra'] = $hoaDon->tien_khach_tra;
                        $mail['phuong_thuc_thanh_toan'] = $hoaDon->phuong_thuc_thanh_toan;
                        $mail['ten_khach'] = $khachHang->ho_va_ten;

                        SendMail::dispatch('Nhà hàng Delicious', $mail, 'HoaDon', $khachHang->email);
                        // return response()->json([
                        //     'status'  => true,
                        //     'message' => "Thanh toán thành công",
                        //     'hoa_don' => $hoaDon,
                        // ]);
                    } else {
                        Log::warning("⚠️ Hóa đơn $maHoaDon đã thanh toán hoặc số tiền không đủ");
                    }
                }
            }
        }

        return response()->json([
            'status' => false,
            'message' => 'Không có giao dịch hợp lệ',
            'data' => $data,
        ]);
    }
}

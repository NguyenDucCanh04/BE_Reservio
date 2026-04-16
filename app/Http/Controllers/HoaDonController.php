<?php

namespace App\Http\Controllers;

use App\Models\ChiTietDatBan;
use App\Models\ChiTietHoaDon;
use App\Models\DatBan;
use App\Models\HoaDon;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class HoaDonController extends Controller
{
    //
    public function inHoaDon($id)
    {
        try {
            $hoaDon = HoaDon::with([
                'datBan.khachHang',   // lấy khách hàng thông qua datBan
                'voucher',            // lấy thông tin voucher
                'chiTietHoaDons.monAn' // chi tiết món ăn
            ])
                ->where('ma_hoa_don', $id)
                ->first();

            if (!$hoaDon) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Hóa đơn không tồn tại!'
                ], 404);
            }

            return response()->json([
                'status'      => true,
                'message'     => 'Lấy thông tin hóa đơn thành công!',
                'khach_hang'  => $hoaDon->datBan->khachHang->ho_va_ten ?? null,
                'data'        => $hoaDon
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi lấy thông tin hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }


    public function index(Request $r)
    {
        $q = HoaDon::query()
            ->withSum('chiTietHoaDons as tong_ct', 'thanh_tien')
            ->leftJoin('dat_bans', 'dat_bans.id', '=', 'hoa_dons.id_dat_ban')
            ->leftJoin('khach_hangs', 'khach_hangs.id', '=', 'dat_bans.id_khach_hang')
            ->select([
                'hoa_dons.*',
                'dat_bans.id_khach_hang',
                'khach_hangs.ho_va_ten as ten_khach_hang',
            ]);

        if ($r->filled('keyword')) {
            $kw = $r->input('keyword');
            $q->where(function ($x) use ($kw) {
                $x->where('hoa_dons.ma_hoa_don', 'like', "%{$kw}%")
                    ->orWhere('khach_hangs.ho_va_ten', 'like', "%{$kw}%");
            });
        }

        if ($r->filled('is_thanh_toan')) {
            $q->where('hoa_dons.is_thanh_toan', $r->input('is_thanh_toan'));
        }

        if ($r->filled('phuong_thuc_thanh_toan')) {
            $q->where('hoa_dons.phuong_thuc_thanh_toan', $r->input('phuong_thuc_thanh_toan'));
        }

        if ($r->filled('date_from')) {
            $q->whereDate('hoa_dons.ngay_dat', '>=', $r->input('date_from'));
        }

        if ($r->filled('date_to')) {
            $q->whereDate('hoa_dons.ngay_dat', '<=', $r->input('date_to'));
        }

        $sortMap = [
            'ma_hoa_don'     => 'hoa_dons.ma_hoa_don',
            'ngay_dat'       => 'hoa_dons.ngay_dat',
            'tong_tien'      => 'hoa_dons.tong_tien',
            'ten_khach_hang' => 'khach_hangs.ho_va_ten',
        ];

        $sortFieldReq = $r->input('sort_field');
        $sortField    = $sortMap[$sortFieldReq] ?? 'hoa_dons.ngay_dat';
        $sortDir      = strtolower($r->input('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $q->orderBy($sortField, $sortDir);

        $per = (int) $r->input('per_page', 10);
        $per = max(1, min($per, 200));
        $p   = $q->paginate($per);

        return response()->json([
            'data' => $p->items(),
            'meta' => [
                'total'        => $p->total(),
                'current_page' => $p->currentPage(),
                'last_page'    => $p->lastPage(),
                'per_page'     => $p->perPage(),
            ],
        ]);
    }


    public function show($id)
    {
        $hoaDon = HoaDon::with(['chiTiet.monAn:id,ten_mon_an'])
            ->findOrFail($id);

        $ct = $hoaDon->chiTiet->map(function ($x) {
            return [
                'id' => $x->id,
                'id_mon_an' => $x->id_mon_an,
                'ten_mon_an' => optional($x->monAn)->ten_mon_an,
                'so_luong' => $x->so_luong,
                'don_gia' => $x->don_gia,
                'thanh_tien' => $x->thanh_tien,
            ];
        });

        return [
            'id' => $hoaDon->id,
            'ma_hoa_don' => $hoaDon->ma_hoa_don,
            'ngay_dat' => $hoaDon->ngay_dat,
            'tong_tien' => $hoaDon->tong_tien,
            'giam_gia' => $hoaDon->giam_gia,
            'tien_khach_tra' => $hoaDon->tien_khach_tra,
            'phuong_thuc_thanh_toan' => $hoaDon->phuong_thuc_thanh_toan,
            'is_thanh_toan' => $hoaDon->is_thanh_toan,
            'chi_tiet' => $ct
        ];
    }

    public function togglePaid($id)
    {
        $hoaDon = HoaDon::findOrFail($id);
        $hoaDon->is_thanh_toan = $hoaDon->is_thanh_toan ? 0 : 1;
        $hoaDon->save();
        return $hoaDon;
    }

    public function taoHoaDon(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $datBan = DatBan::find($id);
            if (!$datBan) {
                return response()->json([
                    'status' => false,
                    'message' => 'Đặt bàn không tồn tại!'
                ], 404);
            }

            $hoaDonTonTai = HoaDon::where('id_dat_ban', $datBan->id)->first();
            if ($hoaDonTonTai) {
                return response()->json([
                    'status'  => false,
                    'code'    => 'HOA_DON_TON_TAI',
                    'message' => 'Đơn đặt bàn này đã có hóa đơn!',
                    'data'    => $hoaDonTonTai->ma_hoa_don
                ], 200);
            }

            // Tạo hóa đơn mới
            $hoaDon = HoaDon::create([
                'ma_hoa_don'      => 'DH' . str_replace('-', '', Str::uuid()->toString()),
                'id_dat_ban'      => $datBan->id,
                'ngay_dat'        => $datBan->thoi_gian_den,
                'tong_tien'       => 0,
                'giam_gia'        => 0,
                'tien_thuc_nhan'  => 0,
                'tien_khach_tra'  => 0,
                'is_thanh_toan'   => 0,
            ]);


            $monHoanThanh = ChiTietDatBan::where('id_dat_ban', $datBan->id)
                ->where('trang_thai_mon', 2) // 2 = đã hoàn thành
                ->get();

            $tongTien = 0;

            foreach ($monHoanThanh as $mon) {
                $thanhTien = $mon->so_luong * $mon->gia;

                ChiTietHoaDon::create([
                    'id_hoa_don' => $hoaDon->id,
                    'id_mon_an'  => $mon->id_mon_an,
                    'so_luong'   => $mon->so_luong,
                    'don_gia'    => $mon->gia,
                    'thanh_tien' => $thanhTien,
                ]);

                $tongTien += $thanhTien;
            }

            $hoaDon->tong_tien = $tongTien;
            $hoaDon->tien_thuc_nhan = $tongTien;
            $hoaDon->save();

            DB::commit();

            // load quan hệ để trả về chi tiết đầy đủ
            // $hoaDon = HoaDon::with(['datBan', 'voucher', 'chiTietHoaDons.monAn'])
            //     ->find($hoaDon->id);

            return response()->json([
                'status'  => true,
                'message' => 'Tạo hóa đơn thành công!',
                'data'    => $hoaDon->ma_hoa_don
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi tạo hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function capNhatHoaDon(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $hoaDon = HoaDon::with(['datBan', 'chiTietHoaDons.monAn'])->find($id);

            if (!$hoaDon) {
                return response()->json([
                    'status' => false,
                    'message' => 'Hóa đơn không tồn tại!'
                ], 404);
            }

            //  Bước 1: Tính lại tổng tiền từ chi tiết hóa đơn
            $tongTien = $hoaDon->chiTietHoaDons->sum('thanh_tien');

            $hoaDon->tong_tien = $tongTien;

            //  Bước 2: Nếu có voucher thì áp dụng
            $voucher = null;
            if ($request->has('id_voucher') && $request->id_voucher) {
                $voucher = Voucher::find($request->id_voucher);
            } elseif ($request->has('ma_voucher') && $request->ma_voucher) {
                $voucher = Voucher::where('ma_voucher', $request->ma_voucher)->first();
            }

            $giamGia = 0;
            if ($voucher) {
                // ví dụ: giảm theo phần trăm
                $giamGia = ($tongTien * $voucher->giam_phan_tram) / 100;

                $hoaDon->id_voucher = $voucher->id;
                $hoaDon->giam_gia = $giamGia;
            } else {
                // nếu không có voucher
                $hoaDon->id_voucher = null;
                $hoaDon->giam_gia = 0;
            }

            //  Bước 3: Tiền thực nhận = tổng tiền - giảm giá
            $hoaDon->tien_thuc_nhan = $tongTien - $giamGia;

            //  Bước 4: Cập nhật phương thức thanh toán & trạng thái nếu có
            if ($request->has('phuong_thuc_thanh_toan')) {
                $hoaDon->phuong_thuc_thanh_toan = $request->phuong_thuc_thanh_toan;
            }
            // if ($request->has('is_thanh_toan')) {
            //     $hoaDon->is_thanh_toan = $request->is_thanh_toan;
            // }

            $hoaDon->save();

            DB::commit();

            // load lại dữ liệu kèm quan hệ để trả về chi tiết
            $hoaDon = HoaDon::with(['datBan', 'voucher', 'chiTietHoaDons.monAn'])
                ->find($hoaDon->id);


            return response()->json([
                'status'  => true,
                'message' => 'Cập nhật hóa đơn thành công!',
                'data'    => $hoaDon
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi cập nhật hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getHoaDon($id)
    {
        try {
            $hoaDon = HoaDon::with(['datBan', 'voucher', 'chiTietHoaDons.monAn'])
                ->where('ma_hoa_don', $id)
                ->first();

            if (!$hoaDon) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Hóa đơn không tồn tại!'
                ], 404);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Lấy thông tin hóa đơn thành công!',
                'data'    => $hoaDon
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi lấy thông tin hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }

    public function capNhatVoucherHoaDon(Request $request, $id)
    {

        DB::beginTransaction();
        try {
            $hoaDon = HoaDon::where('hoa_dons.ma_hoa_don', '=', $id)->first();

            if (!$hoaDon) {
                return response()->json([
                    'status' => false,
                    'message' => 'Hóa đơn không tồn tại!'
                ], 404);
            }

            $tongTien = $hoaDon->chiTietHoaDons->sum('thanh_tien');
            $hoaDon->tong_tien = $tongTien;

            $voucher = null;
            if ($request->filled('voucherId')) {
                $voucher = Voucher::find($request->voucherId);
            } elseif ($request->filled('voucherCode')) {
                $voucher = Voucher::where('ma_code', $request->voucherCode)->first();
            }

            $giamGia = 0;
            if ($voucher) {
                // ✅ Kiểm tra điều kiện đơn hàng tối thiểu
                if ($tongTien >= $voucher->don_hang_toi_thieu) {

                    if ($voucher->loai_giam == 1) {
                        // Giảm theo %
                        $giamGia = ($tongTien * $voucher->so_giam_gia) / 100;
                        // Giới hạn tối đa
                        if ($giamGia > $voucher->so_tien_toi_da) {
                            $giamGia = $voucher->so_tien_toi_da;
                        }
                    } elseif ($voucher->loai_giam == 2) {
                        // Giảm trực tiếp theo số tiền
                        $giamGia = $voucher->so_giam_gia;
                        // Không vượt quá giới hạn
                        if ($giamGia > $voucher->so_tien_toi_da) {
                            $giamGia = $voucher->so_tien_toi_da;
                        }
                    }

                    $hoaDon->id_voucher = $voucher->id;
                    $hoaDon->giam_gia = $giamGia;
                } else {
                    // Không đủ điều kiện áp dụng
                    $hoaDon->id_voucher = null;
                    $hoaDon->giam_gia = 0;
                }
            } else {
                // Không có voucher
                $hoaDon->id_voucher = null;
                $hoaDon->giam_gia = 0;
            }

            // ✅ Tính tiền thực nhận
            $hoaDon->tien_thuc_nhan = $tongTien - $hoaDon->giam_gia;

            // ✅ Cập nhật phương thức thanh toán
            if ($request->has('phuong_thuc_thanh_toan')) {
                $hoaDon->phuong_thuc_thanh_toan = $request->phuong_thuc_thanh_toan;
            }

            $hoaDon->save();
            DB::commit();

            // load lại dữ liệu kèm quan hệ
            $hoaDon = HoaDon::with(['datBan', 'voucher', 'chiTietHoaDons.monAn'])
                ->find($hoaDon->id);

            return response()->json([
                'status'  => true,
                'message' => 'Cập nhật hóa đơn thành công!',
                'data'    => $hoaDon
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi khi cập nhật hóa đơn: ' . $e->getMessage()
            ], 500);
        }
    }
}

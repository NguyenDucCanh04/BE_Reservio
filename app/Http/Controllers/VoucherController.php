<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuaVoucherRequest;
use App\Http\Requests\ThemVoucherRequest;
use App\Http\Requests\XoaVoucherRequest;
use Illuminate\Http\Request;
use App\Models\Voucher;
use Illuminate\Support\Str;

class VoucherController extends Controller
{
    public function uuDaiKhachHang(Request $request)
    {
        $data = Voucher::where('tinh_trang', 1)
            // ->where('thoi_gian_bat_dau', '<=', now())
            // ->where('thoi_gian_ket_thuc', '>=', now())
            ->get();
        return response()->json([
            'status' => 1,
            'data'   => $data
        ]);
    }

    public function layVoucher(Request $request)
    {
        $data = Voucher::all();
        return response()->json([
            'status' => 1,
            'data'   => $data
        ]);
    }
    public function layVoucherKhachHang()
    {
        $data = Voucher::inRandomOrder()->limit(15)->get();

        return response()->json([
            'status' => 1,
            'data'   => $data
        ]);
    }
    public function themVoucher(ThemVoucherRequest $request)
    {
        $data = Voucher::create([
            'ma_code'            => $request->ma_code ?: (string) Str::uuid(),
            'ten_voucher'        => $request->ten_voucher,
            'thoi_gian_bat_dau'  => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
            'loai_giam'          => $request->loai_giam,
            'so_giam_gia'        => $request->so_giam_gia,
            'so_tien_toi_da'     => $request->so_tien_toi_da ?? 0,
            'don_hang_toi_thieu' => $request->don_hang_toi_thieu,
            'tinh_trang'         => $request->tinh_trang,
            'ten_coupon'              => $request->ten_coupon,
        ]);
        return response()->json([
            'status'  => 1,
            'message' => 'Đã thêm mới thành công',
            'data'    => $data
        ]);
    }

    public function suaVoucher(SuaVoucherRequest $request)
    {
        $data = Voucher::where('id', $request->id)->update([
            'ma_code'            => $request->ma_code ?: (string) Str::uuid(),
            'ten_voucher'        => $request->ten_voucher,
            'thoi_gian_bat_dau'  => $request->thoi_gian_bat_dau,
            'thoi_gian_ket_thuc' => $request->thoi_gian_ket_thuc,
            'loai_giam'          => $request->loai_giam,
            'so_giam_gia'        => $request->so_giam_gia,
            'so_tien_toi_da'     => $request->so_tien_toi_da ?? 0,
            'don_hang_toi_thieu' => $request->don_hang_toi_thieu,
            'tinh_trang'         => $request->tinh_trang,
            'ten_coupon'              => $request->ten_coupon,
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Đã cập nhật thành công',
            'data'      => $data
        ]);
    }

    public function xoaVoucher(XoaVoucherRequest $request)
    {
        $data = Voucher::where('id', $request->id)->delete([]);

        return response()->json([
            'status'    => true,
            'message'   => 'Đã xoá thành công',
            'data'      => $data
        ]);
    }
}

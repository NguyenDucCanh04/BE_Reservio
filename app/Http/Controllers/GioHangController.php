<?php

namespace App\Http\Controllers;

use App\Http\Requests\ThemGioHangRequest;
use App\Http\Requests\UpdateGioHangRequest;
use App\Models\ChiTietGioHang;
use App\Models\DatBan;
use App\Models\GioHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GioHangController extends Controller
{
    //
    public function getGioHang(Request $request)
    {
        if (!$request->booking_token) {
            return response()->json([
                'status'        => false,
            ]);
        }
        $gioHang = GioHang::where('gio_hangs.booking_token', '=', $request->booking_token)->first();
        $data = ChiTietGioHang::where('chi_tiet_gio_hangs.id_gio_hang', '=', $gioHang->id)
            ->join('mon_ans', 'mon_ans.id', 'chi_tiet_gio_hangs.id_mon_an')
            ->select('chi_tiet_gio_hangs.id', 'mon_ans.ten_mon_an', 'mon_ans.don_gia', 'chi_tiet_gio_hangs.id_mon_an', 'chi_tiet_gio_hangs.so_luong')
            ->get();
        return response()->json([
            'status'        => true,
            'data' => $data
        ]);
    }

    public function themGioHang(ThemGioHangRequest $request)
    {
        // Nếu chưa có booking_token thì tạo mới
        $booking_token = $request->booking_token ?? Str::uuid()->toString();

        // Tìm hoặc tạo giỏ hàng
        $gioHang = GioHang::firstOrCreate(
            ['booking_token' => $booking_token],
            [
                'id_khach_hang' => auth()->id() ?? null,
                'tinh_trang'    => 0,
            ]
        );

        $idMonAn  = $request->item['id'];
        $soLuong  = $request->input('item.so_luong', 1);
        $gia  = $request->input('item.don_gia', 1);
        $chiTiet = ChiTietGioHang::where('id_gio_hang', $gioHang->id)
            ->where('id_mon_an', $idMonAn)
            ->first();

        if ($chiTiet) {
            // /increment là số lượng tăng thêm
            $chiTiet->increment('so_luong', $soLuong);
        } else {
            ChiTietGioHang::create([
                'id_gio_hang' => $gioHang->id,
                'id_mon_an'   => $idMonAn,
                'gia'         => $gia,
                'so_luong'    => $soLuong,
            ]);
        }

        return response()->json([
            'status'        => true,
            'booking_token' => $booking_token
        ]);
    }

    public function updateGioHang(UpdateGioHangRequest $request)
    {
        $gioHang = GioHang::where('booking_token', $request->booking_token)->first();
        if (!$gioHang) {
            return response()->json(['status' => false, 'msg' => 'Không tìm thấy giỏ hàng'], 404);
        }

        $chiTiet = ChiTietGioHang::where('id_gio_hang', $gioHang->id)
            ->where('id_mon_an', $request->id_mon_an)
            ->first();

        if ($chiTiet) {
            $chiTiet->update(['so_luong' => $request->so_luong]);
        } else {
            ChiTietGioHang::create([
                'id_gio_hang' => $gioHang->id,
                'id_mon_an'   => $request->id_mon_an,
                'so_luong'    => $request->so_luong,
            ]);
        }

        return response()->json(['status' => true]);
    }

    public function deleteGioHang(Request $request)
    {
        $gioHang = GioHang::where('booking_token', $request->booking_token)->first();

        if (!$gioHang) {
            return response()->json(['status' => false, 'message' => 'Không tìm thấy giỏ hàng']);
        }

        ChiTietGioHang::where('id_gio_hang', $gioHang->id)
            ->where('id_mon_an', $request->id_mon_an)
            ->delete();

        return response()->json(['status' => true]);
    }
}

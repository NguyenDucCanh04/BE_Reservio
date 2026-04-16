<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\PhieuDatLich;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class PhieuDatLichController extends Controller
{
    public function huyCaLamAdmin(Request $request, $id)
    {
        $phieuDatLich = PhieuDatLich::where('id_admin', '=', $id)
            ->whereDate('ngay_lam', '=', $request->ngay_lam)
            ->where('thoi_gian_bat_dau', '=', $request->ca_lam)
            ->first();
        if (!$phieuDatLich) {
            return response()->json([
                'status'    => false,
                'message' => "Huỷ lịch làm việc thất bại! Ngày " . $phieuDatLich->ngay_lam . "Ca không tồn tại!"
            ]);
        } else {
            $phieuDatLich->delete();
        }

        return response()->json([
            'status'    => true,
            'message' => "Hủy lịch làm việc thành công"
        ]);
    }
    public function getNhanVien()
    {
        $data = Admin::where('admins.tinh_trang', 1)
            ->select('admins.id', 'admins.ho_va_ten')
            ->get();
        return response()->json([
            'status'   => true,
            'data'      => $data
        ]);
    }
    public function themMoiLichLam(Request $request)
    {
        $batDau = $request->ca_lam;

        // Map giờ bắt đầu -> giờ kết thúc
        $caLam = [
            "08:00:00" => "13:00:00",
            "13:00:00" => "18:00:00",
            "18:00:00" => "23:00:00",
        ];

        $thoiGianKetThuc = $caLam[$batDau] ?? "23:00:00"; // mặc định ca tối
        $phieuDatLich = PhieuDatLich::where('id_admin', '=', $request->id_admin)
            ->whereDate('ngay_lam', '=', $request->ngay_lam)
            ->where('thoi_gian_bat_dau', '=', $request->ca_lam)
            ->first();
        if ($phieuDatLich) {
            return response()->json([
                'status'   => false,
                'message'   => 'Nhân viên này đã đăng ký ca này rồi! Vui lòng không chọn lại'

            ]);
        } else {
            PhieuDatLich::create([
                'id_admin'           => $request->id_admin,
                'ngay_lam'           => $request->ngay_lam,
                'thoi_gian_bat_dau'  => $batDau,
                'thoi_gian_ket_thuc' => $thoiGianKetThuc,
            ]);

            return response()->json([
                'status'   => true,

            ]);
        }
    }
    //
    public function lichLam(Request $request)
    {
        $nhanVien  = Auth::guard('sanctum')->user();

        if ($nhanVien && $nhanVien instanceof Admin) {
            $data  = PhieuDatLich::where('id_admin', '=', $nhanVien->id)
                ->whereBetween('ngay_lam', [$request->tu_ngay, $request->den_ngay])
                ->get();

            return response()->json([
                'message'   => 'Thành công',
                'data'      => $data
            ]);
        } else {
            return response()->json([
                'message'   => 'Không có quyền truy cập'
            ]);
        }
    }
    public function tatCaLichLam(Request $request)
    {
        $data = PhieuDatLich::whereBetween('ngay_lam', [$request->tu_ngay, $request->den_ngay])
            ->join('admins', 'phieu_dat_lichs.id_admin', 'admins.id')
            ->select(
                'admins.id as id_admin',
                'admins.ho_va_ten',
                'phieu_dat_lichs.ngay_lam',
                'phieu_dat_lichs.thoi_gian_bat_dau',
                'phieu_dat_lichs.thoi_gian_ket_thuc'
            )
            ->when($request->id_admin, function ($query) use ($request) {
                return $query->where('phieu_dat_lichs.id_admin', $request->id_admin);
            })
            ->orderBy('admins.id')
            ->orderBy('phieu_dat_lichs.ngay_lam')
            ->orderBy('phieu_dat_lichs.thoi_gian_bat_dau')
            ->get();

        return response()->json([
            'message' => 'Thành công',
            'data'    => $data
        ]);
    }

    public function dangKyLichLam(Request $request)
    {
        $nhanVien = Auth::guard('sanctum')->user();
        $today = Carbon::now()->format('Y-m-d'); // 2025-09-13



        $todayCarbon = Carbon::parse($today);
        $ngayLamCarbon = Carbon::parse($request->ngay_lam);

        if (!$ngayLamCarbon->greaterThanOrEqualTo($todayCarbon->addDays(7))) {
            return response()->json([
                'status'    => false,
                'message' => "Đăng ký lịch làm việc thất bại! Bạn phải đăng ký lich trước 7 ngày! Liên hệ quản lý để giải quyết"
            ]);
        }
        if ($nhanVien && $nhanVien instanceof Admin) {
            // Tách ca làm: "8:00:00 - 13:00:00"
            $caLam = explode('-', $request->ca_lam);

            $gioBatDau = trim($caLam[0]); // "8:00:00"
            $gioKetThuc = trim($caLam[1]); // "13:00:00"
            $phieuDatLich = PhieuDatLich::where('id_admin', '=', $nhanVien->id)
                ->whereDate('ngay_lam', '=', $request->ngay_lam)
                ->where('thoi_gian_bat_dau', '=', $gioBatDau)
                ->first();
            if ($phieuDatLich) {
                return response()->json([
                    'status'    => false,
                    'message' => "Đăng ký lịch làm việc thất bại! Ngày " . $phieuDatLich->ngay_lam . " bạn đã đăng ký ca này rồi!"
                ]);
            } else {
                PhieuDatLich::create([
                    'id_admin'       => $nhanVien->id,
                    'ngay_lam'      => $request->ngay_lam, // kiểu DATE
                    'thoi_gian_bat_dau'  => $gioBatDau,          // kiểu TIME
                    'thoi_gian_ket_thuc' => $gioKetThuc,         // kiểu TIME
                ]);
            }


            return response()->json([
                'status'    => true,
                'message' => "Đăng ký lịch làm việc thành công"
            ]);
        } else {
            return response()->json([
                'message'   => "Chưa đăng nhập"
            ], 401);
        }
    }


    public function huyCaLam(Request $request)
    {

        $nhanVien = Auth::guard('sanctum')->user();
        $today = Carbon::now()->format('Y-m-d'); // 2025-09-13

        $todayCarbon = Carbon::parse($today);
        $ngayLamCarbon = Carbon::parse($request->ngay_lam);

        if (!$ngayLamCarbon->greaterThanOrEqualTo($todayCarbon->addDays(7))) {
            return response()->json([
                'status'    => false,
                'message' => "Huỷ lịch làm việc thất bại! Bạn phải huỷ trước 7 ngày! Liên hệ quản lý để giải quyết"
            ]);
        }
        if ($nhanVien && $nhanVien instanceof Admin) {
            // Tách ca làm: "8:00:00 - 13:00:00"
            // $caLam = explode('-', $request->ca_lam);

            // $gioBatDau = trim($caLam[0]); // "8:00:00"
            // $gioKetThuc = trim($caLam[1]); // "13:00:00"
            $phieuDatLich = PhieuDatLich::where('id_admin', '=', $nhanVien->id)
                ->whereDate('ngay_lam', '=', $request->ngay_lam)
                ->where('thoi_gian_bat_dau', '=', $request->ca_lam)
                ->first();
            if (!$phieuDatLich) {
                return response()->json([
                    'status'    => false,
                    'message' => "Huỷ lịch làm việc thất bại! Ngày " . $phieuDatLich->ngay_lam . "Ca không tồn tại!"
                ]);
            } else {
                $phieuDatLich->delete();
            }

            return response()->json([
                'status'    => true,
                'message' => "Hủy lịch làm việc thành công"
            ]);
        } else {
            return response()->json([
                'message'   => "Chưa đăng nhập"
            ], 401);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\HoaDon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    public function getDoanhThu(Request $request)
    {
        try {
            // Base query (lọc theo thời gian / phương thức)
            $base = HoaDon::query();

            if ($request->filled('date_from')) {
                $base->whereDate('ngay_dat', '>=', $request->input('date_from'));
            }
            if ($request->filled('date_to')) {
                $base->whereDate('ngay_dat', '<=', $request->input('date_to'));
            }
            if ($request->filled('phuong_thuc_thanh_toan')) {
                $base->where('phuong_thuc_thanh_toan', $request->input('phuong_thuc_thanh_toan'));
            }
            // Lọc chỉ lấy hóa đơn đã thanh toán
            $paidOnly = filter_var($request->input('paid_only', 'true'), FILTER_VALIDATE_BOOLEAN);
            if ($paidOnly) {
                $base->where('is_thanh_toan', 1);
            }

            // Tổng doanh thu: ưu tiên tien_thuc_nhan, fallback tong_tien - giam_gia
            $doanhThu = (clone $base)->sum(
                DB::raw('COALESCE(tien_thuc_nhan, tong_tien - COALESCE(giam_gia, 0))')
            );

            //  Tổng đơn đã hoàn thành (đếm hóa đơn sau khi áp bộ lọc)
            $tongDon = (clone $base)->count();

            return response()->json([
                'status'  => true,
                'message' => 'Thống kê tổng quan thành công',
                'data'    => [
                    'tong_doanh_thu' => (int) $doanhThu,
                    'tong_don'       => (int) $tongDon,
                ],
                'filters' => [
                    'date_from' => $request->input('date_from'),
                    'date_to'   => $request->input('date_to'),
                    'pttt'      => $request->input('phuong_thuc_thanh_toan'),
                    'paid_only' => $paidOnly,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Lỗi thống kê: ' . $e->getMessage(),
            ], 500);
        }
    }

    // ...existing code...
    public function thongKeTheoNgay(Request $request)
    {
        try {
            $q = HoaDon::query()->where('is_thanh_toan', 1);

            if ($request->filled('date_from')) $q->whereDate('ngay_dat', '>=', $request->input('date_from'));
            if ($request->filled('date_to'))   $q->whereDate('ngay_dat', '<=', $request->input('date_to'));

            $rows = $q->selectRaw("
            DATE(ngay_dat) AS ngay,
            SUM(COALESCE(tien_thuc_nhan, tong_tien - COALESCE(giam_gia,0))) AS doanh_thu,
            COUNT(*) AS so_don
        ")
                ->groupByRaw('DATE(ngay_dat)')
                ->orderBy('ngay', 'asc')
                ->get();

            return response()->json([
                'status' => true,
                'data'   => $rows
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    // ...existing code...

}

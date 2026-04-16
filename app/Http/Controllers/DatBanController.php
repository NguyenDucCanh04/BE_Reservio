<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewBookingEvent;
use App\Http\Requests\DatBanRequest;
use App\Models\BanAn;
use App\Models\BanAnThoiGian;
use App\Models\ChiTietDatBan;
use App\Models\DatBan;
use App\Models\DatBanBanAn;
use App\Models\GioHang;
use App\Models\KhachHang;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatBanController extends Controller
{
    //trạng thái đặt bàn 0: Chờ xác nhận, 1: Đã xác nhận, 2: Đã đến, 3: Đã hoàn thành, 4: đã thanh toán 5: Đã hủy,
    //tình trạng bàn ăn 1: Trống, 2: Đã đặt, 3: Đang sử dụng, 4: hỏng
    //trạng thái món: 1: chưa chuẩn bị, 2: Đang chuẩn bị, 3: Hoàn thành
    public function themMoiDatBan(Request $request)
    {
        $request->validate([
            'ds_ban'        => 'required|array|min:1',
            'email'         => 'required|email',
            'id_khu_vuc'    => 'required|exists:khu_vucs,id',
            'so_dien_thoai' => 'required|string',
            'ten_khach_hang' => 'required|string',
            'thoi_gian_den' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            // 1. Tìm hoặc tạo mới khách hàng
            $khachHang = KhachHang::firstOrCreate(
                ['email' => $request->email], // điều kiện tìm
                [
                    'ho_va_ten'     => $request->ten_khach_hang,
                    'so_dien_thoai' => $request->so_dien_thoai,
                    'password'      => Hash::make(Str::random(8)), // tạo pass ngẫu nhiên
                ]
            );

            // 2. Tạo đặt bàn
            $datBan = DatBan::create([
                'id_khach_hang' => $khachHang->id,
                'id_khu_vuc'    => $request->id_khu_vuc,
                'thoi_gian_den' => $request->thoi_gian_den,
                'thoi_gian_dat' => now(),
                'so_nguoi'      => count($request->ds_ban),
                'trang_thai'    => 1,
            ]);

            // 3. Gắn bàn vào đặt bàn
            foreach ($request->ds_ban as $idBan) {
                DB::table('dat_ban_ban_ans')->insert([
                    'id_dat_ban'   => $datBan->id,
                    'id_ban_an'    => $idBan,
                    'thoi_gian_den' => $request->thoi_gian_den,
                    'tinh_trang'   => 0,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status'  => 1,
                'message' => 'Đặt bàn thành công',
                'data'    => [
                    'dat_ban' => $datBan,
                    'khach_hang' => $khachHang
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 0,
                'message' => 'Lỗi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function xoaDatBan(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }
        $datBanBanAns = DatBanBanAn::where('id_dat_ban', $datBan->id)->get();
        foreach ($datBanBanAns as $datBanBanAn) {
            $datBanBanAn->delete();
        }
        $datBan->delete();
        return response()->json([
            'status' => true,
            'message' => 'Xoá đặt bàn thành công!'
        ]);
    }

    public function trangThaiMonAn(Request $request, $id)
    {
        // Kiểm tra đăng nhập
        // if (!Auth::check()) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Bạn cần đăng nhập để thực hiện hành động này!'
        //     ], 401);
        // }

        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        // tìm món trong chi tiết đặt bàn
        $chiTiet = ChiTietDatBan::where('id_dat_ban', $datBan->id)
            ->where('id_mon_an', $request->id_mon)
            ->first();

        if (!$chiTiet) {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy món ăn trong đặt bàn này!'
            ], 404);
        }

        // Nếu trạng thái món hiện tại = 2 (Hoàn thành) thì không cho đổi nữa
        if ($chiTiet->trang_thai_mon == 2) {
            return response()->json([
                'status' => false,
                'message' => 'Món ăn đã hoàn thành, không thể thay đổi trạng thái!'
            ], 400);
        }

        // Nếu trạng thái gửi lên giống trạng thái hiện tại thì bỏ qua
        // if ($chiTiet->trang_thai_mon == $request->trang_thai) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Trạng thái món ăn không thay đổi!'
        //     ], 200);
        // }

        // Cập nhật trạng thái món
        $chiTiet->update([
            'trang_thai_mon' => $request->trang_thai_mon + 1
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật trạng thái món thành công!'
        ], 200);
    }


    public function changeStatus(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        $currentStatus = $request->input('trang_thai'); // trạng thái cũ
        $newStatus = null;

        switch ($currentStatus) {
            case 0: // Chờ xác nhận -> Đã xác nhận
                $newStatus = 1;
                break;
            case 1: // Đã xác nhận -> Khách đã đến
                $newStatus = 2;
                break;
            case 2: // Khách đã đến -> Hoàn thành
                $newStatus = 3;
                break;
            case 3: // Đã hoàn thành (không đổi nữa)
                $newStatus = 3;
                break;
            default:
                $newStatus = $currentStatus;
        }

        $datBan->trang_thai = $newStatus;
        $datBan->save();

        // Nếu trạng thái = 2 (đã đến) => set bàn ăn = 3 (đang sử dụng)
        if ($newStatus == 2) {
            DatBanBanAn::where('dat_ban_ban_ans.id_dat_ban', $datBan->id)
                ->join('ban_ans', 'dat_ban_ban_ans.id_ban_an', '=', 'ban_ans.id')
                ->update([
                    'ban_ans.tinh_trang' => 3
                ]);
        }

        // Nếu hủy (2) hoặc hoàn thành (3) => giải phóng bàn (0: trống)
        if (in_array($newStatus, [3, 4])) {
            DatBanBanAn::where('dat_ban_ban_ans.id_dat_ban', $datBan->id)
                ->join('ban_ans', 'dat_ban_ban_ans.id_ban_an', '=', 'ban_ans.id')
                ->update([
                    'ban_ans.tinh_trang' => 1
                ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Cập nhật trạng thái thành công!',
            'data' => $datBan
        ]);
    }

    //cập nhật bàn ăn
    public function themBanAn(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        $banAn = BanAn::find($request->idBan);
        if (!$banAn) {
            return response()->json([
                'status' => false,
                'message' => "Bàn ăn với ID $request->idBan không tồn tại!"
            ], 404);
        }

        if ($banAn->tinh_trang != 1) {
            return response()->json([
                'status' => false,
                'message' => "Bàn {$banAn->so_ban} đã được sử dụng, vui lòng chọn bàn khác!"
            ], 400);
        }

        $banAn->tinh_trang = 2;
        $banAn->save();

        // Lưu vào bảng trung gian dat_ban_ban_an
        DB::table('dat_ban_ban_ans')->insert([
            'id_dat_ban' => $datBan->id,
            'id_ban_an' => $request->idBan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Thêm bàn thành công!',
        ]);
    }

    public function xoaBanAn(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        $banAn = BanAn::find($request->idBan);
        if (!$banAn) {
            return response()->json([
                'status' => false,
                'message' => "Bàn ăn với ID $request->idBan không tồn tại!"
            ], 404);
        }

        // Kiểm tra có tồn tại liên kết bàn với đặt bàn không
        $exists = DB::table('dat_ban_ban_ans')
            ->where('id_dat_ban', $datBan->id)
            ->where('id_ban_an', $request->idBan)
            ->exists();

        if (!$exists) {
            return response()->json([
                'status' => false,
                'message' => "Bàn {$banAn->so_ban} không thuộc đặt bàn này!"
            ], 400);
        }

        // Xoá liên kết
        DB::table('dat_ban_ban_ans')
            ->where('id_dat_ban', $datBan->id)
            ->where('id_ban_an', $request->idBan)
            ->delete();

        // Cập nhật trạng thái bàn về trống
        $banAn->tinh_trang = 1;
        $banAn->save();

        $exists_tinh_trang = DB::table('dat_ban_ban_ans')
            ->where('id_dat_ban', $datBan->id)
            ->exists();

        if (!$exists_tinh_trang) {
            $datBan->trang_thai = 0;
            $datBan->save();
        }
        return response()->json([
            'status' => true,
            'message' => "Xoá bàn {$banAn->so_ban} thành công!"
        ]);
    }

    //cập nhật món ăn
    public function xoaMonAn(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        if ($datBan->trang_thai != 0 && $datBan->trang_thai != 1) {
            return response()->json([
                'status' => false,
                'message' => 'Chỉ có thể xoá món ăn cho các đặt bàn chưa được xác nhận hoặc đã được xác nhận!'
            ], 400);
        }

        $validated = $request->validate([
            'id_mon_an' => 'required|exists:mon_ans,id',
        ]);

        $chiTiet = ChiTietDatBan::where('id_dat_ban', $datBan->id)
            ->where('id_mon_an', $validated['id_mon_an'])
            ->first();

        if (!$chiTiet) {
            return response()->json([
                'status' => false,
                'message' => 'Món ăn không tồn tại trong đặt bàn này!'
            ], 404);
        }

        if ($chiTiet->so_luong > 1) {
            $chiTiet->so_luong -= 1;
            $chiTiet->save();
        } else {
            $chiTiet->delete();
        }

        return response()->json([
            'status' => true,
            'message' => 'Xoá món ăn thành công!',
            'data' => ChiTietDatBan::where('id_dat_ban', $datBan->id)->get()
        ]);
    }


    public function themMonAn(Request $request, $id)
    {
        // return response()->json($request->all());
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }
        //hoàn thành và huỷ không thể thêm món
        if ($datBan->trang_thai == 3 && $datBan->trang_thai == 4) {
            return response()->json([
                'status' => false,
                'message' => 'Chỉ có thể thêm món ăn cho các đặt bàn chưa được xác nhận hoặc đã được xác nhận!'
            ], 400);
        }

        $validated = $request->validate([
            'id_mon_an' => 'required|exists:mon_ans,id',
            'so_luong' => 'required|integer|min:1',
        ]);

        // Kiểm tra món ăn đã tồn tại trong chi tiết đặt bàn chưa
        $chiTiet = ChiTietDatBan::where('id_dat_ban', $datBan->id)
            ->where('id_mon_an', $validated['id_mon_an'])
            ->first();

        if ($chiTiet) {
            // Cập nhật số lượng nếu món ăn đã tồn tại
            $chiTiet->so_luong += $validated['so_luong'];
            $chiTiet->save();
        } else {
            // Thêm mới món ăn vào chi tiết đặt bàn
            ChiTietDatBan::create([
                'id_dat_ban' => $datBan->id,
                'id_mon_an' => $validated['id_mon_an'],
                'so_luong' => $validated['so_luong'],
                'gia' => DB::table('mon_ans')->where('id', $validated['id_mon_an'])->value('don_gia'),
                'trang_thai_mon' => 0,
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Thêm món ăn vào đặt bàn thành công!',
            'data' => ChiTietDatBan::where('id_dat_ban', $datBan->id)->get()
        ]);
    }

    public function monAn()
    {
        $monAn = DB::table('mon_ans')
            ->where('tinh_trang', 1) // Chỉ lấy món ăn có trạng thái "Đang phục vụ"
            ->select('id', 'ten_mon_an', 'hinh_anh', 'don_gia', 'mo_ta')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $monAn
        ]);
    }

    public function chiTietDatBan($id)
    {
        // Lấy thông tin đặt bàn + khách hàng + khu vực + voucher
        $datBan = DatBan::with([
            'khachHang:id,ho_va_ten,email,so_dien_thoai',
            'khuVuc:id,ten_khu_vuc',
            'voucher:id,ma_code'
        ])
            ->where('id', $id)
            ->first(['id', 'id_khach_hang', 'id_khu_vuc', 'id_voucher', 'trang_thai',]);


        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        // Lấy danh sách món ăn trong chi tiết đặt bàn
        $monAn = ChiTietDatBan::join('mon_ans', 'chi_tiet_dat_bans.id_mon_an', '=', 'mon_ans.id')
            ->where('chi_tiet_dat_bans.id_dat_ban', $id)
            ->select(
                'mon_ans.id',
                'mon_ans.ten_mon_an',
                'mon_ans.hinh_anh',
                'chi_tiet_dat_bans.so_luong',
                'chi_tiet_dat_bans.gia',
                'chi_tiet_dat_bans.trang_thai_mon'
            )
            ->get();

        // Lấy danh sách bàn được xếp cho đặt bàn
        $banAn = DatBanBanAn::join('ban_ans', 'dat_ban_ban_ans.id_ban_an', '=', 'ban_ans.id')
            ->where('dat_ban_ban_ans.id_dat_ban', $id)
            ->select('ban_ans.id', 'ban_ans.so_ban')
            ->distinct()
            ->get();

        // Trả về dữ liệu gộp
        return response()->json([
            'status' => true,
            'data' => [
                'dat_ban' => $datBan,
                'mon_an'  => $monAn,
                'ban_an'  => $banAn
            ]
        ]);
    }

    // public function xepBan(Request $request, $id)
    // {
    //     $datBan = DatBan::find($id);
    //     if (!$datBan) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Đặt bàn không tồn tại!'
    //         ], 404);
    //     }

    //     if ($datBan->tinh_trang != 0  && $datBan->tinh_trang != 1) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Chỉ có thể xếp bàn cho các đặt bàn chưa được xác nhận hoặc đã được xác nhận!'
    //         ], 400);
    //     }


    //     $dsBan = $request->ds_ban;

    //     // Kiểm tra trạng thái các bàn
    //     foreach ($dsBan as $idBan) {
    //         $banAn = BanAn::find($idBan);
    //         if (!$banAn) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => "Bàn ăn với ID $idBan không tồn tại!"
    //             ], 404);
    //         }

    //         if ($banAn->tinh_trang != 1) {
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => "Bàn {$banAn->so_ban} đã được sử dụng, vui lòng chọn bàn khác!"
    //             ], 400);
    //         }
    //     }

    //     // $datBanBanAn = DatBanBanAn::where('id_dat_ban', '=', $datBan->id)
    //     //     ->where('thoi_gian_den', $datBan->thoi_gian_den)
    //     //     ->first();
    //     // if ($datBanBanAn) {
    //     //     return response()->json([
    //     //         'status' => false,
    //     //         'message' => "Bàn {$banAn->so_ban} đã được sử dụng, vui lòng chọn bàn khác!"
    //     //     ], 400);
    //     // }

    //     // Cập nhật trạng thái các bàn
    //     foreach ($dsBan as $idBan) {
    //         $banAn = BanAn::find($idBan);
    //         $banAn->tinh_trang = 2; // Đã được sử dụng
    //         $banAn->save();

    //         // Lưu vào bảng trung gian dat_ban_ban_an
    //         DB::table('dat_ban_ban_ans')->insert([
    //             'id_dat_ban' => $datBan->id,
    //             'id_ban_an' => $idBan,
    //             'thoi_gian_den' => $datBan->thoi_gian_den,
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ]);
    //     }

    //     // Cập nhật trạng thái đặt bàn
    //     $datBan->trang_thai = 1; // Đã xếp bàn
    //     $datBan->save();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Xếp bàn thành công!',
    //         'data' => [
    //             'dat_ban' => $datBan,
    //             'ds_ban' => BanAn::whereIn('id', $dsBan)->get()
    //         ]
    //     ]);
    // }



    public function xepBan(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ], 404);
        }

        if ($datBan->tinh_trang != 0 && $datBan->tinh_trang != 1) {
            return response()->json([
                'status' => false,
                'message' => 'Chỉ có thể xếp bàn cho các đặt bàn chưa được xác nhận hoặc đã được xác nhận!'
            ], 400);
        }

        $dsBan = (array) $request->ds_ban;
        if (empty($dsBan)) {
            return response()->json([
                'status' => false,
                'message' => 'Vui lòng chọn ít nhất 1 bàn để xếp!'
            ]);
        }

        // Lấy "ngày" của thời gian đến để so sánh theo ngày
        $ngayDen = Carbon::parse($datBan->thoi_gian_den)->toDateString();

        // 1) Kiểm tra tồn tại + trạng thái "trống" (tùy bạn có muốn giữ kiểm tra này không)
        $banList = BanAn::whereIn('id', $dsBan)->get()->keyBy('id');
        foreach ($dsBan as $idBan) {
            if (!$banList->has($idBan)) {
                return response()->json([
                    'status' => false,
                    'message' => "Bàn ăn với ID $idBan không tồn tại!"
                ], 404);
            }
            if ($banList[$idBan]->tinh_trang != 1) { // 1 = trống/sẵn sàng
                return response()->json([
                    'status' => false,
                    'message' => "Bàn {$banList[$idBan]->so_ban} không ở trạng thái trống!"
                ], 400);
            }
        }

        // 2) Chặn xếp trùng NGÀY cho cùng bàn (khác đặt bàn)
        $conflictBanIds = DB::table('dat_ban_ban_ans')
            ->whereIn('dat_ban_ban_ans.id_ban_an', $dsBan)
            ->whereDate('dat_ban_ban_ans.thoi_gian_den', $ngayDen) // so sánh theo ngày
            ->where('dat_ban_ban_ans.id_dat_ban', '!=', $datBan->id) // bỏ qua chính nó (nếu xếp lại)
            ->pluck('dat_ban_ban_ans.id_ban_an')
            ->unique()
            ->values()
            ->all();

        if (!empty($conflictBanIds)) {
            $soBans = BanAn::whereIn('id', $conflictBanIds)->pluck('so_ban')->implode(', ');
            return response()->json([
                'status'  => false,
                'message' => "Các bàn {$soBans} đã có lịch trong ngày {$ngayDen}. Vui lòng chọn bàn khác!"
            ]);
        }

        // 3) Ghi pivot (không đổi trạng thái bàn)
        DB::transaction(function () use ($dsBan, $datBan) {
            $now  = now();
            $rows = [];
            foreach ($dsBan as $idBan) {
                $rows[] = [
                    'id_dat_ban'   => $datBan->id,
                    'id_ban_an'    => $idBan,
                    'thoi_gian_den' => $datBan->thoi_gian_den, // lưu đúng datetime đến
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
            // Nếu có unique index, insertOrIgnore giúp tránh trùng chính nó khi gọi lại
            DB::table('dat_ban_ban_ans')->insertOrIgnore($rows);

            // Cập nhật trạng thái ĐẶT BÀN
            $datBan->trang_thai = 1; // đã xếp bàn
            $datBan->save();
        });



        return response()->json([
            'status'  => true,
            'message' => 'Xếp bàn thành công!',
            'data'    => [
                'dat_ban' => $datBan,
                'ds_ban'  => BanAn::whereIn('id', $dsBan)->get(),
            ],
        ]);
    }

    // public function xepLaiBan(Request $request, $id)
    // {
    //     $datBan = DatBan::find($id);
    //     if (!$datBan) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Đặt bàn không tồn tại!'
    //         ], 404);
    //     }

    //     if ($datBan->trang_thai != 1) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Chỉ có thể xếp lại bàn cho các đặt bàn đã được xếp bàn!'
    //         ], 400);
    //     }

    //     // Lấy danh sách bàn đã được xếp cho đặt bàn này
    //     $dsBanAn = DB::table('dat_ban_ban_ans')
    //         ->where('id_dat_ban', $datBan->id)
    //         ->pluck('id_ban_an');

    //     // Cập nhật trạng thái các bàn về "Còn trống"
    //     foreach ($dsBanAn as $idBan) {
    //         $banAn = BanAn::find($idBan);
    //         if ($banAn) {
    //             $banAn->tinh_trang = 1; // Còn trống
    //             $banAn->save();
    //         }
    //     }

    //     // Xóa các bản ghi trong bảng trung gian
    //     DB::table('dat_ban_ban_ans')->where('id_dat_ban', $datBan->id)->delete();

    //     // Cập nhật trạng thái đặt bàn về "Chờ xác nhận"
    //     $datBan->trang_thai = 0; // Chờ xác nhận
    //     $datBan->save();

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Xếp lại bàn thành công! Đặt bàn hiện đang ở trạng thái chờ xác nhận.',
    //         'data' => $datBan
    //     ]);
    // }

    public function xepLaiBan(Request $request, $id)
    {
        $datBan = DatBan::find($id);
        if (!$datBan) {
            return response()->json([
                'status' => false,
                'message' => 'Đặt bàn không tồn tại!'
            ]);
        }

        // Chỉ cho xếp lại khi đơn đã được xếp bàn
        if ((int) $datBan->trang_thai !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'Chỉ có thể xếp lại bàn cho các đặt bàn đã được xếp bàn!'
            ]);
        }

        DB::beginTransaction();
        try {
            // 1) Xóa các bản ghi pivot của đơn này (không cập nhật trạng thái bàn)
            DB::table('dat_ban_ban_ans')
                ->where('id_dat_ban', $datBan->id)
                ->delete();

            // 2) Đưa đơn về "chờ xác nhận"
            $datBan->trang_thai = 0; // 0 = chờ xác nhận
            $datBan->save();

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Xếp lại bàn thành công! Đặt bàn hiện đang ở trạng thái chờ xác nhận.',
                'data'    => $datBan,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status'  => false,
                'message' => 'Có lỗi xảy ra khi xếp lại bàn!',
                'error'   => $e->getMessage(),
            ]);
        }
    }

    // public function getBanAn(Request $request, $id, $thoiGianDen)
    // {
    //     // return response()->json([
    //     //     'status'  => true,
    //     //     'id' => $id,
    //     //     'thoiGianDen' => $thoiGianDen,
    //     // ]);

    //     if ($id == 0) {
    //         $query = BanAn::join('khu_vucs', 'ban_ans.id_khu_vuc', '=', 'khu_vucs.id')
    //             ->select('ban_ans.*', 'khu_vucs.ten_khu_vuc')
    //             ->get();
    //         return response()->json([
    //             'status' => true,
    //             'data'   => $query,
    //         ]);
    //     }
    //     $query = BanAn::join('khu_vucs', 'ban_ans.id_khu_vuc', '=', 'khu_vucs.id')
    //         ->where('ban_ans.id_khu_vuc', $id)
    //         ->select('ban_ans.*', 'khu_vucs.ten_khu_vuc')
    //         ->get();
    //     return response()->json([
    //         'status' => true,
    //         'data'   => $query,
    //     ]);
    // }
    //
    public function getBanAn(Request $request, $id, $thoiGianDen)
    {
        // return response()->json([
        //     'id' => $id,
        //     'thoiGianDen'   => $thoiGianDen,
        // ]);
        $ngayDen = Carbon::parse($thoiGianDen)->toDateString();
        // Lấy danh sách id bàn đã được đặt trong ngày $thoiGianDen
        $banDaDat = DB::table('dat_ban_ban_ans')
            ->whereDate('thoi_gian_den', $ngayDen)
            ->pluck('id_ban_an')
            ->all();

        if ($id == 0) {
            $query = BanAn::join('khu_vucs', 'ban_ans.id_khu_vuc', '=', 'khu_vucs.id')
                ->whereNotIn('ban_ans.id', $banDaDat) // loại bỏ bàn đã đặt
                ->select('ban_ans.*', 'khu_vucs.ten_khu_vuc')
                ->get();

            return response()->json([
                'status' => true,
                'data'   => $query,
            ]);
        }

        $query = BanAn::join('khu_vucs', 'ban_ans.id_khu_vuc', '=', 'khu_vucs.id')
            ->where('ban_ans.id_khu_vuc', $id)
            ->whereNotIn('ban_ans.id', $banDaDat) // loại bỏ bàn đã đặt
            ->select('ban_ans.*', 'khu_vucs.ten_khu_vuc')
            ->get();

        return response()->json([
            'status' => true,
            'data'   => $query,
        ]);
    }


    public function listDatBan()
    {
        $data = DatBan::join('khach_hangs', 'dat_bans.id_khach_hang', 'khach_hangs.id')
            ->join('khu_vucs', 'dat_bans.id_khu_vuc', 'khu_vucs.id')
            ->select('dat_bans.*', 'khach_hangs.ho_va_ten', 'khu_vucs.ten_khu_vuc')
            ->orderBy('dat_bans.created_at', 'desc')
            //lấy đơn đặt trong tháng trở lại cho đến mới nhất
            ->where('dat_bans.created_at', '>=', Carbon::now()->subDays(200))
            ->get();
        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function datBan(DatBanRequest $request)
    {

        DB::beginTransaction();

        try {
            // Tìm hoặc tạo khách hàng
            $khachHang = KhachHang::firstOrCreate(
                ['email' => $request->email],
                [
                    'ho_va_ten' => $request->ho_va_ten,
                    'so_dien_thoai' => $request->so_dien_thoai,
                    'password' => bcrypt(Str::random(8)),
                    'tinh_trang' => 0,
                ]
            );

            // Tạo đặt bàn
            $datBan = DatBan::create([
                'id_khach_hang' => $khachHang->id,
                'ten_khach_hang' => $request->ho_va_ten,
                'id_khu_vuc' => $request->id_khu_vuc,
                'thoi_gian_dat' => now(),
                'thoi_gian_den' => \Carbon\Carbon::parse($request->ngay_den . ' ' . $request->gio_den),
                'so_nguoi' => $request->so_nguoi,
                'yeu_cau_dac_biet' => $request->yeu_cau_dac_biet ?? '',
                'id_voucher' => $request->id_voucher ?? null,
                'trang_thai' => 0,
            ]);

            // Xử lý giỏ hàng nếu có
            $coMonAn = false;
            if ($request->booking_token) {
                $gioHang = GioHang::with('chiTiet')
                    ->where('booking_token', $request->booking_token)
                    ->first();

                if ($gioHang && $gioHang->chiTiet->isNotEmpty()) {
                    $coMonAn = true;

                    foreach ($gioHang->chiTiet as $item) {
                        ChiTietDatBan::create([
                            'id_dat_ban' => $datBan->id,
                            'id_mon_an' => $item->id_mon_an,
                            'so_luong' => $item->so_luong,
                            'gia' => $item->gia,
                            'trang_thai_mon' => 0,
                        ]);
                    }
                }
            }

            DB::commit();

            // Gửi event realtime (sau commit để lỗi broadcast không rollback DB)
            try {
                $khachHangEvent = KhachHang::join('dat_bans', 'dat_bans.id_khach_hang', 'khach_hangs.id')
                    ->where('khach_hangs.id', $datBan->id_khach_hang)
                    ->first();
                event(new NewBookingEvent($datBan, $khachHangEvent));
            } catch (\Throwable $broadcastError) {
                // Bỏ qua lỗi broadcast, đặt bàn vẫn thành công
                \Log::warning('Broadcast event lỗi: ' . $broadcastError->getMessage());
            }

            return response()->json([
                'status' => true,
                'message' => 'Đặt bàn thành công!',
                'data' => $datBan
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function timKhachHang(Request $request)
    {
        $keyword = $request->input('keyword');
        $khachHangs = KhachHang::where('email', 'like', "%$keyword%")
            ->orWhere('so_dien_thoai', 'like', "%$keyword%")
            ->first();
        if (!$khachHangs) {
            return response()->json([
                'status' => false,
                'message' => 'Khách hàng không tồn tại!'
            ]);
        }
        $datBans = DatBan::where('id_khach_hang', $khachHangs->id)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json([
            'status' => true,
            'data' => $datBans
        ]);
    }
}

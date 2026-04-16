<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function DangXuat()
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof Admin) {
            DB::table('personal_access_tokens')
                ->where('id', $user->currentAccessToken()->id)
                ->delete();
            return response()->json([
                'status'  => 1,
                'message' => "Đăng xuất thành công",
            ]);
        } else {
            return response()->json([
                'status'  => 0,
                'message' => "Có lỗi xảy ra",
            ]);
        }
    }

    public function DangXuatAll()
    {
        $user = Auth::guard('sanctum')->user();
        if ($user && $user instanceof Admin) {
            $user->tokens()->delete();
            return response()->json([
                'status'  => 1,
                'message' => "Đăng xuất tất cả thiết bị thành công",
            ]);
        }
        return response()->json([
            'status'  => 0,
            'message' => "Có lỗi xảy ra",
        ]);
    }

    public function Login(AdminLoginRequest $request)
    {
        $xac_thuc = Auth::guard('admin')->attempt([
            'email'     => $request->email,
            'password'  => $request->password
        ]);

        if ($xac_thuc) {
            $user = Auth::guard('admin')->user();

            if ($user->tinh_trang == 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Tài khoản của bạn đã bị khóa',
                ]);
            }

            // Lấy danh sách chức năng theo chức vụ
            $chuc_nangs = DB::table('phan_quyens')
                ->join('chuc_nangs', 'phan_quyens.id_chuc_nang', '=', 'chuc_nangs.id')
                ->where('phan_quyens.id_chuc_vu', $user->id_chuc_vu)
                ->select('chuc_nangs.id', 'chuc_nangs.ten_chuc_nang')
                ->get();

            return response()->json([
                'status'    => true,
                'message'   => 'Đăng nhập thành công',
                'token'     => $user->createToken('Admin_Token')->plainTextToken,
                'ten_admin' => $user->ho_va_ten,
                // 'user'      => $user,
                'chuc_nang' => $chuc_nangs
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Email hoặc mật khẩu không đúng!',
            ]);
        }
    }

    public function checkToken()
    {
        $user_login = Auth::guard('sanctum')->user();
        if ($user_login) {
            return response()->json([
                'status'    => 1,
                'ho_ten'    => $user_login->ho_va_ten
            ]);
        } else {
            return response()->json([
                'status'    => 0,
                'message'   => 'Bạn cần đăng nhập hệ thống!'
            ]);
        }
    }

    public function layChucNang()
    {
        $user_login = Auth::guard('sanctum')->user();
        if (!$user_login) {
            return response()->json([
                'status'    => false,
                'message'   => 'Bạn cần đăng nhập hệ thống!'
            ]);
        }
        $chucNang = DB::table('phan_quyens')
            ->join('chuc_nangs', 'phan_quyens.id_chuc_nang', '=', 'chuc_nangs.id')
            ->where('phan_quyens.id_chuc_vu', $user_login->id_chuc_vu)
            ->select('chuc_nangs.id', 'chuc_nangs.ten_chuc_nang')
            ->orderBy('chuc_nangs.id', 'asc')
            ->get();

        return response()->json([
            'status'    => true,
            'chucNang'  => $chucNang
        ]);
    }

    public function layLoaiMonAn()
    {
        $data = DB::table('loai_mon_ans')
            ->select('id', 'ten_loai_mon_an')
            ->where('tinh_trang', 1)
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    //Nhân viên
    // public function getData()
    // {
    //     $data = Admin::get();

    //     return response()->json([
    //         'data' => $data
    //     ]);
    // }

    public function getData()
    {
        $data = Admin::with('chucVu')->get();

        return response()->json([
            'data' => $data
        ]);
    }


    public function store(Request $request)
    {
        Admin::create([
            'ho_va_ten'     => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'password'      => bcrypt($request->password),
            'ngay_sinh'     => $request->ngay_sinh,
            'tinh_trang'    => $request->tinh_trang, // trạng thái lấy từ dropdown
            'id_chuc_vu'  => $request->id_chuc_vu,
        ]);
        return response()->json([
            'status' => true,
            'message' => "Đã tạo mới nhân viên " . $request->ho_va_ten . " thành công.",
        ]);
    }

    public function update(Request $request)
    {
        Admin::find($request->id)->update([
            'ho_va_ten'     => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'password'      => bcrypt($request->password),
            'ngay_sinh'     => $request->ngay_sinh,
            'tinh_trang'    => $request->tinh_trang, // trạng thái lấy từ dropdown
            'id_chuc_vu'  => $request->id_chuc_vu,
        ]);
        return response()->json([
            'status' => true,
            'message' => "Đã cập nhật nhân viên " . $request->ho_va_ten . " thành công.",
        ]);
    }

    public function destroy(Request $request)
    {
        Admin::find($request->id)->delete();
        return response()->json([
            'status' => true,
            'message' => "Đã xóa nhân viên thành công.",
        ]);
    }

    public function layChucVu()
    {
        $data = DB::table('chuc_vus')
            ->select('id', 'ten_chuc_vu')
            ->where('tinh_trang', 1)
            ->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    // Đăng xuất khỏi phiên hiện tại
    public function Logout(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user) {
            // Xóa token hiện tại
            $user->currentAccessToken()->delete();
            return response()->json([
                'status' => true,
                'message' => 'Đăng xuất thành công!'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy người dùng đăng nhập!'
            ]);
        }
    }

    //Đăng xuất khỏi tất cả các thiết bị (xóa hết token)
    public function LogoutAll(Request $request)
    {
        $user = Auth::guard('sanctum')->user();
        if ($user) {
            // Xóa toàn bộ token
            $user->tokens()->delete();
            return response()->json([
                'status' => true,
                'message' => 'Đăng xuất tất cả thiết bị thành công!'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Không tìm thấy người dùng đăng nhập!'
            ]);
        }
    }
}

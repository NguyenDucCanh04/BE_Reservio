<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\SendMail;
use App\Mail\MasterMail;
use App\Models\KhachHang;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class KhachHangController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'ho_va_ten' => 'required|string|max:255',
            'email'    => 'required|email|unique:khach_hangs,email',
            'so_dien_thoai'    => 'required|unique:khach_hangs,so_dien_thoai',
            'password' => 'required|min:6',
            'dia_chi'  => 'required|string|max:255',
            'ngay_sinh'      => 'required|date',
        ]);

        $khachHang = new KhachHang();
        $khachHang->ho_va_ten = $request->ho_va_ten;
        $khachHang->email    = $request->email;
        $khachHang->so_dien_thoai    = $request->so_dien_thoai;
        $khachHang->password = bcrypt($request->password);
        $khachHang->dia_chi  = $request->dia_chi;
        $khachHang->ngay_sinh      = $request->ngay_sinh;
        $khachHang->save();


        $data['ten_khach'] = $request->ho_va_ten;
        $data['ma_code'] = "VC8AC81F5D";
        // Mail::to($request->email)->send(new MasterMail('Nhà hàng hàng Delicious', $data, 'MailVoucher'));
        SendMail::dispatch('Nhà hàng Delicious', $data, 'MailVoucher', $request->email);
        return response()->json([
            'message' => 'Đăng ký thành công!',
            'user'    => $khachHang
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('khach_hang')->attempt($credentials)) {
            $user = Auth::guard('khach_hang')->user();
            $token = $user->createToken('KhachHangToken')->plainTextToken;

            return response()->json([
                'token' => $token,
                'user' => $user,
                'message' => 'Đăng nhập thành công!'
            ], 200);
        } else {
            return response()->json([
                'message' => 'Email hoặc mật khẩu không đúng!'
            ], 401);
        }
    }
    //google login
    // B1: Lấy link Google login để FE redirect tới
    public function redirectToGoogle()
    {
        // $url = Socialite::driver('google')->stateless()->redirect()->getTargetUrl();
        // dd($url);
        return Socialite::driver('google')->stateless()->redirect();
        // dd($url);
    }

    // B2: Google trả về callback -> xử lý login
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Tìm khách hàng theo email hoặc google_id
            $khachHang = KhachHang::where('email', $googleUser->getEmail())
                ->orWhere('google_id', $googleUser->getId())
                ->first();

            if (!$khachHang) {
                // Tạo khách hàng mới
                $khachHang = KhachHang::create([
                    'ho_va_ten'  => $googleUser->getName(),
                    'email'      => $googleUser->getEmail(),
                    'google_id'  => $googleUser->getId(),
                    'avatar'     => $googleUser->getAvatar(),
                    'tinh_trang' => true,
                    'password'   => bcrypt(Str::random(16)), // fallback
                ]);
            } else {
                // Cập nhật thông tin
                $khachHang->update([
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                ]);
            }

            // Tạo token API (Sanctum)
            $token = $khachHang->createToken('GoogleAuthToken')->plainTextToken;

            // Redirect về trang chủ FE kèm token
            return redirect("http://localhost:5173/?token={$token}");
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đăng nhập thất bại',
                'error'   => $e->getMessage(),
            ], 401);
        }
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đăng xuất thành công'
        ]);
    }
    //
    public function profile()
    {
        $user_login = auth('sanctum')->user();
        return response()->json([
            'status'    => 1,
            'ho_va_ten' => $user_login->ho_va_ten,
            'email'     => $user_login->email,
            'so_dien_thoai' => $user_login->so_dien_thoai,
            'dia_chi'   => $user_login->dia_chi,
            'ngay_sinh' => $user_login->ngay_sinh,
            'avatar'    => $user_login->avatar,
        ]);
    }

    public function checkToken()
    {
        $user_login = auth('sanctum')->user();
        if ($user_login && $user_login instanceof KhachHang) {
            return response()->json([
                'status'    => 1,
                'data'   => [
                    'avatar' => $user_login->avatar,
                    'ho_va_ten' => $user_login->ho_va_ten,
                    'so_dien_thoai' => $user_login->so_dien_thoai,
                    'email' => $user_login->email
                ],

            ]);
        } else {
            return response()->json([
                'status'    => 0,
                'ho_ten'    => null
            ]);
        }
    }

    public function DangXuat()
    {
        $user = Auth::guard('sanctum')->user();
        if ($user) {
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
        if ($user) {
            $ds_token = $user->tokens;
            foreach ($ds_token as $key => $value) {
                $value->delete();
            }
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

    public function redirect()
    {
        return Socialite::driver('facebook')->stateless()->redirect();
    }

    public function callback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->stateless()->user();

            // Tìm theo email hoặc facebook_id
            $khachHang = KhachHang::where('email', $facebookUser->getEmail())
                ->orWhere('facebook_id', $facebookUser->getId())
                ->first();

            if (!$khachHang) {
                // Nếu chưa tồn tại -> tạo mới
                $khachHang = KhachHang::create([
                    'ho_va_ten'  => $facebookUser->getName(),
                    'email'      => $facebookUser->getEmail(),
                    'facebook_id' => $facebookUser->getId(),
                    'avatar'     => $facebookUser->getAvatar(),
                    'tinh_trang' => true,
                    'password'   => bcrypt(Str::random(16)), // fallback
                ]);
            } else {
                // Nếu đã tồn tại -> cập nhật facebook_id + avatar
                $khachHang->update([
                    'facebook_id' => $facebookUser->getId(),
                    'avatar'      => $facebookUser->getAvatar(),
                ]);
            }

            // Tạo token API (Sanctum)
            $token = $khachHang->createToken('FacebookAuthToken')->plainTextToken;

            // Redirect về FE kèm token
            return redirect("http://localhost:5173/?token={$token}");
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Đăng nhập Facebook thất bại',
                'error'   => $e->getMessage(),
            ], 401);
        }
    }


    public function loginWithToken(Request $request)
    {
        try {
            $facebookUser = Socialite::driver('facebook')->stateless()
                ->userFromToken($request->access_token);
            $user = KhachHang::updateOrCreate(
                ['facebook_id' => $facebookUser->getId()],
                [
                    'ho_va_ten' => $facebookUser->getName(),
                    'email'     => $facebookUser->getEmail(),
                    // 'avatar'    => $facebookUser->getAvatar(),
                    'password'  => bcrypt(Str::random(16)),
                ]
            );

            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'token' => $token,
                'user'  => $user
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getData()
    {
        $data = KhachHang::get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        KhachHang::create([
            'ho_va_ten'     => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'password'      => bcrypt($request->password),
            'ngay_sinh'     => $request->ngay_sinh,
            'tinh_trang'    => $request->tinh_trang, // trạng thái lấy từ dropdown

        ]);
        return response()->json([
            'status' => true,
            'message' => "Đã tạo mới khách hàng " . $request->ho_va_ten . " thành công.",
        ]);
    }

    public function update(Request $request)
    {
        KhachHang::find($request->id)->update([
            'ho_va_ten'     => $request->ho_va_ten,
            'email'         => $request->email,
            'so_dien_thoai' => $request->so_dien_thoai,
            'dia_chi'       => $request->dia_chi,
            'password'      => bcrypt($request->password),
            'ngay_sinh'     => $request->ngay_sinh,
            'tinh_trang'    => $request->tinh_trang, // trạng thái lấy từ dropdown

        ]);
        return response()->json([
            'status' => true,
            'message' => "Đã cập nhật khách hàng " . $request->ho_va_ten . " thành công.",
        ]);
    }

    public function destroy(Request $request)
    {
        KhachHang::find($request->id)->delete();
        return response()->json([
            'status' => true,
            'message' => "Đã xóa khách hàng thành công.",
        ]);
    }
}

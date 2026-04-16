<?php

use App\Events\NewBookingEvent;
use App\Events\PaymentSuccess;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DatBanController;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\KhuVucController;
use App\Http\Controllers\MonAnController;
use App\Http\Controllers\UploadController;
use App\Models\DatBan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ChatBotController;
use App\Http\Controllers\DoanhThuController;
use App\Http\Controllers\HoaDonController;
use App\Http\Controllers\PhieuDatLichController;
use App\Http\Controllers\TaiChinhController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\VoucherController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/admin/dang-nhap', [AdminController::class, 'Login']);
Route::get('/admin/check-token', [AdminController::class, 'checkToken']);
Route::get('/admin/lay-chuc-nang', [AdminController::class, 'layChucNang']);
Route::post('/upload', [UploadController::class, 'upload']);
// Route::post('/test-broadcast', function (Request $request) {
//     $datBan = DatBan::find('1');
//     event(new \App\Events\NewBookingEvent($datBan));
//     return response()->json(['status' => $request->all()]);
// });

Route::prefix('admin')->group(function () {
    // Route::post('/dang-nhap', [AdminController::class, 'Login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/dang-xuat', [AdminController::class, 'Logout']);
        Route::get('/dang-xuat-tat-ca', [AdminController::class, 'LogoutAll']);
    });
});




Route::prefix('admin')->group(function () {
    Route::get('/dang-xuat', [AdminController::class, 'DangXuat']);
    Route::get('/dang-xuat-all', [AdminController::class, 'DangXuatAll']);
    Route::get('/lay-loai-mon-an', [AdminController::class, 'layLoaiMonAn'])->middleware('AdminMiddle');
    Route::get('/lay-danh-sach-mon-an', [MonAnController::class, 'layListMonAn'])->middleware('AdminMiddle');
    Route::post('/them-mon-an', [MonAnController::class, 'themMonAn'])->middleware('AdminMiddle');
    Route::post('/xoa-mon-an', [MonAnController::class, 'xoaMonAn'])->middleware('AdminMiddle');
    Route::post('/sua-mon-an', [MonAnController::class, 'suaMonAn'])->middleware('AdminMiddle');

    //đặt bàn
    Route::get('/dat-ban', [DatBanController::class, 'listDatBan']);

    Route::post('/dat-ban/tim-khach-hang', [DatBanController::class, 'timKhachHang']);
    Route::post('/dat-ban/them-moi', [DatBanController::class, 'themMoiDatBan']);
    Route::post('/huy-dat-ban', [DatBanController::class, 'huyDatBan']);
    Route::delete('/delete-dat-ban/{id}', [DatBanController::class, 'xoaDatBan']);
    Route::put('/dat-ban/xac-nhan/{id}', [DatBanController::class, 'xacNhanDatBan']);
    Route::put('/get-ban-an/{id}/{thoiGianDen}', [DatBanController::class, 'getBanAn']);
    Route::post('/dat-ban/xep-ban/{id}', [DatBanController::class, 'xepBan']);
    Route::post('/dat-ban/xep-lai-ban/{id}', [DatBanController::class, 'xepLaiBan']);
    Route::put('/dat-ban/chi-tiet/{id}', [DatBanController::class, 'chiTietDatBan']);
    Route::get('/mon-an', [DatBanController::class, 'monAn']);
    Route::post('/dat-ban/them-mon/{id}', [DatBanController::class, 'themMonAn']);
    Route::post('/dat-ban/xoa-mon/{id}', [DatBanController::class, 'xoaMonAn']);
    Route::put('/dat-ban/trang-thai-mon/{id}', [DatBanController::class, 'trangThaiMonAn']);

    Route::post('/dat-ban/them-ban/{id}', [DatBanController::class, 'themBanAn']);
    Route::post('/dat-ban/xoa-ban/{id}', [DatBanController::class, 'xoaBanAn']);

    Route::put('/dat-ban/trang-thai/{id}', [DatBanController::class, 'changeStatus']);

    //hoá đơn
    Route::post('/hoa-don/get-data', [HoaDonController::class, 'index']);
    Route::put('/hoa-don/tao-hoa-don/{id}', [HoaDonController::class, 'taoHoaDon']);
    Route::put('/hoa-don/lay-hoa-don/{id}', [HoaDonController::class, 'getHoaDon']);
    Route::put('/hoa-don/cap-nhat-hoa-don/{id}', [HoaDonController::class, 'capNhatHoaDon']);
    Route::put('/hoa-don/cap-nhat-hoa-don/them-voucher/{id}', [HoaDonController::class, 'capNhatVoucherHoaDon']);
    Route::put('/hoa-don/print/{id}', [HoaDonController::class, 'inHoaDon']);

    //Đăng ký lịch làm
    Route::get('/lich-lam/nhan-vien', [PhieuDatLichController::class, 'getNhanVien']);
    Route::post('/lich-lam/data', [PhieuDatLichController::class, 'tatCaLichLam']);
    Route::post('/lich-lam', [PhieuDatLichController::class, 'lichLam']);
    Route::post('/dang-ky-lich-lam', [PhieuDatLichController::class, 'dangKyLichLam']);
    Route::post('/dang-ky-lich-lam/them-moi', [PhieuDatLichController::class, 'themMoiLichLam']);
    Route::post('/huy-ca-lam', [PhieuDatLichController::class, 'huyCaLam']);
    Route::post('/huy-ca-lam/{id}', [PhieuDatLichController::class, 'huyCaLamAdmin']);
    //Khách hàng
    Route::get('/khach-hang/data', [KhachHangController::class, 'getData']);
    Route::post('/khach-hang/create', [KhachHangController::class, 'store']);
    Route::post('/khach-hang/update', [KhachHangController::class, 'update']);
    Route::post('/khach-hang/delete', [KhachHangController::class, 'destroy']);

    //Nhân viên
    Route::get('/nhan-vien/data', [AdminController::class, 'getData']);
    Route::post('/nhan-vien/create', [AdminController::class, 'store']);
    Route::post('/nhan-vien/update', [AdminController::class, 'update']);
    Route::post('/nhan-vien/delete', [AdminController::class, 'destroy']);
    Route::get('/lay-chuc-vu', [AdminController::class, 'layChucVu']);


    //doanh thu
    Route::get('/doanh-thu/data', [ThongKeController::class, 'getDoanhThu']);
    Route::get('/doanh-thu/thong-ke-theo-ngay', [ThongKeController::class, 'thongKeTheoNgay']);
});

Route::get('/homepage-uu-dai', [VoucherController::class, 'uuDaiKhachHang']);
Route::get('/lay-loai-voucher', [VoucherController::class, 'layVoucher']);
Route::get('/homepage-uu-dai', [VoucherController::class, 'layVoucherKhachHang']);
Route::post('/them-voucher', [VoucherController::class, 'themVoucher']);
Route::put('/sua-voucher', [VoucherController::class, 'suaVoucher']);
Route::post('/xoa-voucher', [VoucherController::class, 'xoaVoucher']);



Route::post('/khach-hang/register', [KhachHangController::class, 'register']);
Route::post('/khach-hang/login', [KhachHangController::class, 'login']);
Route::prefix('khach-hang')->group(function () {
    Route::get('/homepage/mon-an', [HomepageController::class, 'MonAn']);
    Route::get('/lay-danh-sach-mon-an', [MonAnController::class, 'layListMonAn']);
    Route::get('/lay-loai-mon-an', [MonAnController::class, 'layLoaiMonAn']);
    Route::get('/lay-mon-an-theo-loai/{id}', [MonAnController::class, 'layMonAnTheoLoai']);
    Route::get('/chi-tiet-mon-an/{id}', [MonAnController::class, 'chiTietMonAn']);
    Route::get('/check-token', [KhachHangController::class, 'checkToken']);
    Route::get('/profile', [KhachHangController::class, 'profile'])->middleware('KhachHangMiddle');
    Route::get('/dang-xuat', [KhachHangController::class, 'DangXuat']);

    //giỏ hàng
    Route::post('/them-gio-hang', [GioHangController::class,  'themGioHang']);
    Route::post('/get-gio-hang', [GioHangController::class,  'getGioHang']);
    Route::post('/update-gio-hang', [GioHangController::class,  'updateGioHang']);
    Route::post('/delete-gio-hang', [GioHangController::class,  'deleteGioHang']);

    //đặt bàn
    Route::get('/get-khu-vuc', [KhuVucController::class, 'getData']);
    Route::post('/dat-ban', [DatBanController::class, 'datBan']);
});

Route::get('/auth/facebook/redirect', [KhachHangController::class, 'redirect']);
Route::get('/auth/facebook/callback', [KhachHangController::class, 'callback']);

// Dùng cho test Postman với access_token từ Graph API Explorer
Route::post('/auth/facebook/login', [KhachHangController::class, 'loginWithToken']);


Route::get('/auth/google/redirect', [KhachHangController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [KhachHangController::class, 'handleGoogleCallback']);


Route::get('/lich-su-giao-dich', [TaiChinhController::class, 'getGiaoDich']);
Route::get('/xu-ly-giao-dich', [TaiChinhController::class, 'xuLyGiaoDich']);

Route::post('/chat', [ChatBotController::class, 'reply']);


Route::get('/test-broadcast', function () {
    broadcast(new PaymentSuccess('Hoá đơn ', '23445', 1));
    return 'event sent!';
});
// Route::get('/test-broadcast-1', function () {
//     broadcast(new NewBookingEvent("Đã có đặt bàn mới"));
//     return response()->json(['status' => 'ok']);;
// });
// Route::get('/hoa-dons', [HoaDonController::class, 'index']);
// Route::get('/hoa-dons/{id}', [HoaDonController::class, 'show']);
// Route::patch('/hoa-dons/{id}/toggle-paid', [HoaDonController::class, 'togglePaid']);

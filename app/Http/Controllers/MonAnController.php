<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuaMonAnRequest;
use App\Http\Requests\ThemMonAnRequest;
use App\Models\LoaiMonAn;
use App\Models\MonAn;
use Illuminate\Http\Request;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Support\Facades\DB;

class MonAnController extends Controller
{
    //
    public function layListMonAn(Request $request)
    {
        $monAns = MonAn::get();
        return response()->json(
            [
                'success' => true,
                'data' => $monAns
            ]
        );
    }

    public function layLoaiMonAn(Request $request)
    {
        $loaiMon = LoaiMonAn::select('loai_mon_ans.id','loai_mon_ans.ten_loai_mon_an')->get();
        return response()->json(
            [
                'success' => true,
                'data' => $loaiMon
            ]
        );
    }

    public function themMonAn(ThemMonAnRequest $request)
    {
        // ✅ Validate dữ liệu cơ bản
        $request->validate([
            'ten_mon_an' => 'required|string|max:255',
            'mo_ta' => 'nullable|string',
            'don_gia' => 'required|numeric',
            'tinh_trang' => 'required|boolean',
            'id_loai_mon_an' => 'required|integer',
            'thoi_gian_che_bien' => 'nullable|integer',
            'hinh_anh' => 'nullable|file|image|max:5120', // tối đa 5MB
        ]);

        // ✅ Cấu hình Cloudinary trực tiếp
        Configuration::instance([
            'cloud' => [
                'cloud_name' => 'doi9yxpvt',
                'api_key'    => '981925161882877',
                'api_secret' => 'sm9QJnBSIx5ejVTTCC_H2u7idRk',
            ],
            'url' => ['secure' => true]
        ]);

        $url = null;

        // ✅ Nếu có file thì upload lên Cloudinary
        if ($request->hasFile('hinh_anh')) {
            $file = $request->file('hinh_anh');
            $upload = (new UploadApi())->upload($file->getRealPath(), [
                'folder' => 'laravel_uploads'
            ]);
            $url = $upload['secure_url'];
        }

        // ✅ Lưu vào DB
        $monAnId = DB::table('mon_ans')->insertGetId([
            'ten_mon_an' => $request->ten_mon_an,
            'mo_ta' => $request->mo_ta,
            'don_gia' => $request->don_gia,
            'tinh_trang' => $request->tinh_trang,
            'id_loai_mon_an' => $request->id_loai_mon_an,
            'thoi_gian_che_bien' => $request->thoi_gian_che_bien,
            'hinh_anh' => $url,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thêm món ăn thành công!',
            'data' => [
                'id' => $monAnId,
                'ten_mon_an' => $request->ten_mon_an,
                'hinh_anh' => $url,
            ]
        ]);
    }

    public function xoaMonAn(Request $request)
    {
        // Tìm món ăn theo id
        $monAn = MonAn::find($request->id);

        if (!$monAn) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy món ăn'
            ], 404);
        }

        if (!$monAn->hinh_anh) {
            return response()->json([
                'success' => false,
                'message' => 'Món ăn này không có hình ảnh'
            ], 400);
        }

        // Cắt public_id từ URL
        // Ví dụ URL: https://res.cloudinary.com/demo/image/upload/v1234567890/laravel_uploads/abcxyz.jpg
        $url = $monAn->hinh_anh;
        // Lấy phần sau "upload/"
        $path = explode('/upload/', $url)[1] ?? null;

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể phân tích URL'
            ], 400);
        }

        // Bỏ phần version (vd: v1234567890/)
        $pathParts = explode('/', $path);
        if (isset($pathParts[0]) && str_starts_with($pathParts[0], 'v')) {
            array_shift($pathParts); // bỏ version
        }

        // Ghép lại để được public_id gốc (bỏ đuôi .jpg, .png...)
        $publicIdWithExt = implode('/', $pathParts);
        $publicId = pathinfo($publicIdWithExt, PATHINFO_FILENAME);

        // Nếu ảnh nằm trong folder thì giữ nguyên folder
        $folder = pathinfo($publicIdWithExt, PATHINFO_DIRNAME);
        if ($folder && $folder !== '.') {
            $publicId = $folder . '/' . $publicId;
        }
        // Config Cloudinary
        Configuration::instance([
            'cloud' => [
                'cloud_name' => 'doi9yxpvt',
                'api_key'    => '981925161882877',
                'api_secret' => 'sm9QJnBSIx5ejVTTCC_H2u7idRk',
            ],
            'url' => ['secure' => true]
        ]);
        // return response()->json([
        //     'success' => false,
        //     'message' => 'Không thể xóa hình ảnh từ Cloudinary',
        //     'cloudinary_result' => $publicId
        // ], 500);
        // Gọi Cloudinary xóa ảnh
        $result = (new UploadApi())->destroy($publicId);

        // Xóa cột hinh_anh trong DB (nếu muốn)
        $monAn->hinh_anh = null;
        if ($result['result'] !== 'ok') {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa hình ảnh từ Cloudinary',
                'cloudinary_result' => $result
            ], 500);
        }

        $monAn->delete(); // Xóa món ăn khỏi DB
        // Nếu chỉ muốn xóa hình ảnh mà không xóa món ăn, thì bỏ dòng trên và chỉ cần cập nhật cột hinh_anh
        // $monAn->hinh_anh = null;
        //
        // $monAn->save();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa món ăn và hình ảnh thành công',
            'cloudinary_result' => $result
        ]);
    }

    public function suaMonAn(SuaMonAnRequest $request,)
    {
        $monAn = MonAn::find($request->id);
        return response()->json([
            'success' => false,
            'message' => $request->all()
        ]);
        if (!$monAn) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy món ăn'
            ], 404);
        }

        Configuration::instance([
            'cloud' => [
                'cloud_name' => 'doi9yxpvt',
                'api_key'    => '981925161882877',
                'api_secret' => 'sm9QJnBSIx5ejVTTCC_H2u7idRk',
            ],
            'url' => ['secure' => true]
        ]);

        $url = $monAn->hinh_anh;

        // Nếu có ảnh mới thì xóa ảnh cũ + upload ảnh mới
        if ($request->hasFile('hinh_anh')) {
            // Xóa ảnh cũ trên Cloudinary nếu tồn tại
            if ($monAn->hinh_anh) {
                $urlOld = $monAn->hinh_anh;
                $path = explode('/upload/', $urlOld)[1] ?? null;

                if ($path) {
                    $pathParts = explode('/', $path);
                    if (isset($pathParts[0]) && str_starts_with($pathParts[0], 'v')) {
                        array_shift($pathParts);
                    }

                    $publicIdWithExt = implode('/', $pathParts);
                    $publicId = pathinfo($publicIdWithExt, PATHINFO_FILENAME);

                    $folder = pathinfo($publicIdWithExt, PATHINFO_DIRNAME);
                    if ($folder && $folder !== '.') {
                        $publicId = $folder . '/' . $publicId;
                    }

                    (new UploadApi())->destroy($publicId);
                }
            }
            // Upload ảnh mới
            $file = $request->file('hinh_anh');
            $upload = (new UploadApi())->upload($file->getRealPath(), [
                'folder' => 'laravel_uploads'
            ]);
            $url = $upload['secure_url'];
        }

        $monAn->update([
            'ten_mon_an' => $request->ten_mon_an,
            'mo_ta' => $request->mo_ta,
            'don_gia' => $request->don_gia,
            'tinh_trang' => $request->tinh_trang,
            'id_loai_mon_an' => $request->id_loai_mon_an,
            'thoi_gian_che_bien' => $request->thoi_gian_che_bien,
            'hinh_anh' => $url,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật món ăn thành công!',
            'data' => $monAn
        ]);
    }
}

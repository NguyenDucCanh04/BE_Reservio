<?php

namespace App\Http\Controllers;

use App\Models\MonAn;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    //
    public function MonAn(Request $request)
    {
        $monAns = MonAn::inRandomOrder()
            ->select('mon_ans.id', 'mon_ans.ten_mon_an', 'mon_ans.mo_ta', 'mon_ans.don_gia', 'mon_ans.tinh_trang', 'mon_ans.hinh_anh', 'mon_ans.thoi_gian_che_bien', 'loai_mon_ans.ten_loai_mon_an')
            ->join('loai_mon_ans', 'mon_ans.id_loai_mon_an', '=', 'loai_mon_ans.id')
            ->limit(3)
            ->get();
        return response()->json(
            [
                'success' => true,
                'data' => $monAns
            ]
        );
    }
}

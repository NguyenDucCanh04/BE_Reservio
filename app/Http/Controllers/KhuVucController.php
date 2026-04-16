<?php

namespace App\Http\Controllers;

use App\Models\KhuVuc;
use Illuminate\Http\Request;

class KhuVucController extends Controller
{
    //
    public function getData()
    {
        $data = KhuVuc::get();
        return response()->json([
            'data'  => $data
        ]);
    }
}

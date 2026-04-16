<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        if (!$request->hasFile('image')) {
            return response()->json(['error' => 'No file uploaded'], 400);
        }

        // Config trực tiếp
        Configuration::instance([
            'cloud' => [
                'cloud_name' => 'doi9yxpvt',
                'api_key'    => '981925161882877',
                'api_secret' => 'sm9QJnBSIx5ejVTTCC_H2u7idRk',
            ],
            'url' => ['secure' => true]
        ]);

        $file = $request->file('image');

        // Upload bằng UploadApi
        $upload = (new UploadApi())->upload($file->getRealPath(), [
            'folder' => 'laravel_uploads'
        ]);

        return response()->json([
            'url' => $upload['secure_url']
        ]);
    }
}

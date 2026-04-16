<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuaMonAnRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'ten_mon_an'        => 'required|string|max:255',
            'mo_ta'             => 'nullable|string',
            'don_gia'           => 'required|numeric',
            'tinh_trang'        => 'required|boolean',
            'id_loai_mon_an'    => 'required|integer',
            'thoi_gian_che_bien' => 'nullable|integer',
            // 'hinh_anh'          => 'nullable|file|image|max:5120', // tối đa 5MB
        ];
    }

    public function messages()
    {
        return [
            'ten_mon_an.required'       => 'Tên món ăn là bắt buộc.',
            'ten_mon_an.string'         => 'Tên món ăn phải là chuỗi ký tự.',
            'ten_mon_an.max'            => 'Tên món ăn không được vượt quá 255 ký tự.',

            'mo_ta.string'              => 'Mô tả phải là chuỗi ký tự.',

            'don_gia.required'          => 'Đơn giá là bắt buộc.',
            'don_gia.numeric'           => 'Đơn giá phải là số.',

            'tinh_trang.required'       => 'Tình trạng là bắt buộc.',
            'tinh_trang.boolean'        => 'Tình trạng chỉ có thể là 0 hoặc 1.',

            'id_loai_mon_an.required'   => 'Loại món ăn là bắt buộc.',
            'id_loai_mon_an.integer'    => 'Loại món ăn phải là số nguyên.',

            'thoi_gian_che_bien.integer' => 'Thời gian chế biến phải là số nguyên.',

            // 'hinh_anh.file'             => 'Hình ảnh không hợp lệ.',
            'hinh_anh.image'            => 'Hình ảnh phải là định dạng ảnh (jpg, png, jpeg...).',
            'hinh_anh.max'              => 'Hình ảnh không được vượt quá 5MB.',
        ];
    }
}

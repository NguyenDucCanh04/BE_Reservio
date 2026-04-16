<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGioHangRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'booking_token' => 'required|string',
            'id_mon_an'     => 'required|integer',
            'so_luong'      => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'booking_token.required' => 'Thiếu mã booking.',
            'id_mon_an.required'     => 'Món ăn không hợp lệ.',
            'so_luong.required'      => 'Số lượng bắt buộc.',
            'so_luong.min'           => 'Số lượng tối thiểu là 1.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatBanRequest extends FormRequest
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
            'ho_va_ten'        => 'required|string|max:255',
            'email'            => 'required|email',
            'so_dien_thoai'    => 'required|string|max:15',
            'id_khu_vuc'       => 'required|exists:khu_vucs,id',
            'ngay_den'         => 'required|date',
            'gio_den'          => 'required',
            'so_nguoi'         => 'required|integer|min:1',
            'yeu_cau_dac_biet' => 'nullable|string',
            'id_voucher'       => 'nullable|exists:vouchers,id',
            'booking_token'    => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'ho_va_ten.required'     => 'Vui lòng nhập họ và tên.',
            'ho_va_ten.string'       => 'Họ và tên phải là chuỗi ký tự.',
            'ho_va_ten.max'          => 'Họ và tên không được vượt quá 255 ký tự.',

            'email.required'         => 'Vui lòng nhập email.',
            'email.email'            => 'Email không hợp lệ.',

            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
            'so_dien_thoai.string'   => 'Số điện thoại phải là chuỗi ký tự.',
            'so_dien_thoai.max'      => 'Số điện thoại không được vượt quá 15 ký tự.',

            'id_khu_vuc.required'    => 'Vui lòng chọn khu vực.',
            'id_khu_vuc.exists'      => 'Khu vực không hợp lệ.',

            'ngay_den.required'      => 'Vui lòng chọn ngày đến.',
            'ngay_den.date'          => 'Ngày đến không hợp lệ.',

            'gio_den.required'       => 'Vui lòng chọn giờ đến.',

            'so_nguoi.required'      => 'Vui lòng nhập số người.',
            'so_nguoi.integer'       => 'Số người phải là số nguyên.',
            'so_nguoi.min'           => 'Số người tối thiểu là 1.',

            'yeu_cau_dac_biet.string' => 'Yêu cầu đặc biệt phải là chuỗi ký tự.',

            'id_voucher.exists'      => 'Voucher không hợp lệ.',

            'booking_token.string'   => 'Booking token phải là chuỗi ký tự.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuaVoucherRequest extends FormRequest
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
            'id'                => 'required|exists:vouchers,id',
            'ma_code'           => [
                'nullable',
                Rule::unique('vouchers', 'ma_code')->ignore($this->id),
            ],
            'ten_voucher'       => 'required|string|max:255',
            'thoi_gian_bat_dau' => 'required|date',
            'thoi_gian_ket_thuc' => 'required|date|after_or_equal:thoi_gian_bat_dau',
            'loai_giam'         => 'required|in:0,1',
            'so_giam_gia'       => 'required|integer|min:1',
            'so_tien_toi_da'    => 'nullable|integer|min:0',
            'don_hang_toi_thieu' => 'required|integer|min:0',
            'tinh_trang'        => 'nullable|in:0,1',
            'value'             => 'nullable|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'id.required'        => 'Thiếu ID voucher cần sửa.',
            'id.exists'          => 'Voucher không tồn tại trong hệ thống.',

            'ma_code.uuid'       => 'Mã voucher phải đúng định dạng UUID.',
            'ma_code.unique'     => 'Mã voucher đã tồn tại trong hệ thống.',

            'ten_voucher.required'          => 'Vui lòng nhập tên voucher.',
            'thoi_gian_bat_dau.required'    => 'Vui lòng nhập ngày bắt đầu.',
            'thoi_gian_ket_thuc.required'   => 'Vui lòng nhập ngày kết thúc.',
            'thoi_gian_ket_thuc.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',

            'loai_giam.required' => 'Vui lòng chọn loại giảm (0 = %, 1 = số tiền).',
            'so_giam_gia.required' => 'Vui lòng nhập mức giảm.',
            'so_giam_gia.integer'  => 'Mức giảm phải là số nguyên.',

            'so_tien_toi_da.integer' => 'Số tiền tối đa phải là số nguyên.',
            'don_hang_toi_thieu.required' => 'Vui lòng nhập đơn hàng tối thiểu.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemGioHangRequest extends FormRequest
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
            'item.id'       => 'required|exists:mon_ans,id',
        ];
    }

    public function messages()
    {
        return [
            'item.id.required'   => 'Món ăn không để trống',
            'item.id.exists'     => 'Món ăn không tồn tại',
        ];
    }
}

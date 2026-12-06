<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // sometimes: chỉ kiểm tra khi client có gửi trường đó
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            // unique nhưng bỏ qua chính user đang sửa (giữ nguyên SĐT cũ không bị báo trùng)
            'phone' => ['sometimes', 'required', 'regex:/^0[0-9]{9}$/', Rule::unique('users')->ignore($this->user()->id)],
        ];
    }
}

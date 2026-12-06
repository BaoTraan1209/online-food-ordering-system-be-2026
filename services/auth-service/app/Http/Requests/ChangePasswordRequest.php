<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password:api'], // rule có sẵn của Laravel: so với mật khẩu hiện tại
            'password' => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ];
    }
}

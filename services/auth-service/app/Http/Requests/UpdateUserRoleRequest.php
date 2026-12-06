<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRoleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'role' => ['required', 'exists:roles,code'], // phải là 1 trong 6 code trong bảng roles
        ];
    }
}

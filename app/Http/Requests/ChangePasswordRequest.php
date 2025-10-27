<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "oldPassword" => ["required", "string", "max:255"],
            "newPassword" => ["required", "string", "min:8", "max:255"],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

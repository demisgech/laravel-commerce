<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
//    public function authorize(): bool
//    {
//        return false;
//    }

    public function rules(): array
    {
        return [
            "first_name" => ["required", "string", "max:255", "min:3"],
            "last_name" => ["required", "string", "max:255", "min:3"],
            "email" => ["required", "string", "email", "max:255", "min:3", "unique:users,email"],
        ];
    }
}

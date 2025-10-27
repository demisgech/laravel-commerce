<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UserRegisterRequest extends FormRequest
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
            "email" => ["required", "email", "max:255", "unique:users"],
            "password" => ["required", "min:8", "max:25"],
        ];
    }

//    protected function failedValidation(Validator $validator)
//    {
//        throw new ValidationException($validator, response()->json([
//            'success' => false,
//            'message' => 'Validation failed',
//            'errors' => $validator->errors(),
//        ], 422));
//    }
}

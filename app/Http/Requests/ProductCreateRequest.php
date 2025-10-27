<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductCreateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            "title" => ["required", "string", "max:255","min:3"],
            "description" => ["required", "string", "min:3"],
            "slug" => ["required", "string", "max:255", "min:3"],
            "unit_price" => ["required", "numeric:10", "min:0"],
            "quantity" => ["required", "integer", "min:1"],
            "category_id" => ["required", "integer", "exists:categories,id"],
        ];
    }
}

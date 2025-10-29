<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CartAddItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "productId" => ["required", "integer", "exists:products,id"],
            "quantity" => ["required", "integer", "min:1"],
        ];
    }
}

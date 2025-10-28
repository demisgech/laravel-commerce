<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            "categoryName" => $this->name,
            "products" => SimpleProductResource::collection($this->products)
        ];
    }
}

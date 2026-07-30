<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'category' => $this->category?->slug,
            'category_label' => $this->category?->name,
            'price' => $this->price,
            'stock' => $this->stock,
            'image_url' => $this->image ? Storage::disk('public')->url($this->image) : null,
            'is_available' => $this->stock > 0,
        ];
    }
}

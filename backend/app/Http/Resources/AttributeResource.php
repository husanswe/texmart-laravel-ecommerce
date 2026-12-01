<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Explicit fields rather than parent::toArray(): name, unit and value are
        // translatable, and raw serialisation would send every translation.
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'unit' => $this->unit,
            'values' => $this->whenLoaded('attributeValue', fn () => $this->attributeValue->map(fn ($v) => [
                'id' => $v->id,
                'value' => $v->value,
            ])->values()),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TranslationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'namespace' => $this->namespace,
            'group' => $this->group,
            'key' => $this->key,
            'description' => $this->description,
            'values' => TranslationValueResource::collection($this->whenLoaded('values')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
        ];
    }
}

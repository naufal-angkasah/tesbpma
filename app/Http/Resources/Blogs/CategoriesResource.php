<?php

namespace App\Http\Resources\Blogs;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'id'                => $this->id,
            'uuid'              => $this->uuid,
            'name'              => $this->name,
            'description'       => $this->description,
            'is_active'         => $this->is_active,
            'created_at'        => $this->created_at->toDateTimeString(),
        ];

        // Featured image logic
        $defaultImage = $this->getFirstMedia('default_image');
        if ($defaultImage) {
            $data['default_image'] = [
                'url' => $defaultImage->getUrl(),
                'name' => $defaultImage->name,
                'thumbnail_url' => $defaultImage->getUrl('thumb'),
                'mime_type' => $defaultImage->mime_type,
            ];
        }

        return $data;
    }
}

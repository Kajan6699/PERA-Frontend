<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'title'   => $this->title,
            'img'     => $this->img,
            'blurb'   => $this->blurb,
            'owner'   => $this->owner,
            'address' => $this->address,
            'price'   => $this->price,
            'status'  => $this->status,
            'images'  => $this->images ?? [],
            'created_at' => $this->created_at,
        ];
    }
}

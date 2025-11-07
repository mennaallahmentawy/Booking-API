<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);

          return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'date' => $this->date,
            'available_seats' => $this->available_seats,
            'images' => $this->getMedia('event_images')->map(
                function ($media){
                    return $media->getUrl();
                }
            ),
            'category_id' => $this->category_id,
        ];
    }
}

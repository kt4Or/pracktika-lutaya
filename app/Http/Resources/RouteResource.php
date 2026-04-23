<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RouteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id маршрута' => $this->id,
            'Номер маршрута' => $this->route_number,
            'Нач остановка' => $this->start_point,
            'Конч остановка' => $this->end_point,
            'цена' => $this->price,

            'рейсы' => FlightResource::collection($this->whenLoaded('flights'))
        ];
    }
}

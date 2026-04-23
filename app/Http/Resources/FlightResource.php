<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FlightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'айди рейса' => $this->id,
            'номер рейса' => $this->flight_number,
            'номер автобуса' => $this->bus_id,
            'номер маршрута' => $this->route_id,
            'время начала  рейса' => $this->departure_time,
            'время конца рейса' => $this->arrival_time,
        ];
    }
}

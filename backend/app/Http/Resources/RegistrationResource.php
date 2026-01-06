<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'name'=>$this->name,
            'vegetarian'=>(bool) $this->vegetarian,
            'date'=>$this->date ? $this->date->toDateString() :null,
            'arrived'=>$this->arrived ? (string)$this->arrived :'Nem érkezett meg.',
        ];
    }
}

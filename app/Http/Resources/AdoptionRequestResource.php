<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdoptionRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'message' => $this->message,

            'pet' => $this->whenLoaded('pet', function () {
                return [
                    'id' => $this->pet?->id,
                    'name' => $this->pet?->name,
                    'species' => $this->pet?->species ?? $this->pet?->type,
                    'breed' => $this->pet?->breed,
                    'age' => $this->pet?->age,
                    'gender' => $this->pet?->gender,
                    'status' => $this->pet?->status,
                ];
            }),

            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user?->id,
                    'name' => $this->user?->name,
                    'email' => $this->user?->email,
                ];
            }),

            'created_at' => $this->created_at,
        ];
    }
}
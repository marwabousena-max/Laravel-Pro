<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $user = $request->user();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'species' => $this->species ?? null,
            'type' => $this->type ?? $this->species ?? null,
            'breed' => $this->breed ?? null,
            'age' => $this->age ?? null,
            'gender' => $this->gender ?? null,
            'description' => $this->description,
            'status' => $this->status ?? 'available',

            'image_url' => $this->image
                ? asset('storage/' . $this->image)
                : null,

            'is_favorite' => $user
                ? $this->favorites()->where('user_id', $user->id)->exists()
                : false,

            'favorites_count' => $this->whenCounted('favorites'),
            'medical_records_count' => $this->whenCounted('medicalRecords'),

            'shelter' => $this->whenLoaded('shelter', function () {
                return [
                    'id' => $this->shelter?->id,
                    'name' => $this->shelter?->name,
                    'email' => $this->shelter?->email,
                    'shelter_name' => $this->shelter?->shelter_name,
                ];
            }),

            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
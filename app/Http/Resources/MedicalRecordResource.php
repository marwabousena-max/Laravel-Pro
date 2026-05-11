<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MedicalRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pet_id' => $this->pet_id,
            'title' => $this->title,
            'description' => $this->description,
            'record_date' => $this->record_date,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
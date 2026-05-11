<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdoptionRequestResource;
use App\Models\AdoptionRequest;
use App\Models\Pet;
use Illuminate\Http\Request;

class AdoptionApiController extends Controller
{
    public function index(Request $request)
    {
        $query = AdoptionRequest::with(['pet', 'user'])->latest();

        if (! $request->user()->isAdmin() && ! $request->user()->isShelter()) {
            $query->where('user_id', $request->user()->id);
        }

        return AdoptionRequestResource::collection($query->paginate(12));
    }

    public function store(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        if (($pet->status ?? 'available') !== 'available') {
            return response()->json(['message' => 'This pet is not available for adoption.'], 422);
        }

        $adoption = AdoptionRequest::create([
            'pet_id' => $pet->id,
            'user_id' => $request->user()->id,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        $pet->update(['status' => 'pending']);

        return new AdoptionRequestResource($adoption->load(['pet', 'user']));
    }

    public function approve(Request $request, AdoptionRequest $adoptionRequest)
    {
        if (! $request->user()->isAdmin() && ! $request->user()->isShelter()) {
            abort(403);
        }

        $adoptionRequest->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        $adoptionRequest->pet->update([
            'status' => 'adopted',
            'adopted_at' => now(),
        ]);

        AdoptionRequest::where('pet_id', $adoptionRequest->pet_id)
            ->where('id', '!=', $adoptionRequest->id)
            ->update(['status' => 'rejected']);

        return new AdoptionRequestResource($adoptionRequest->fresh()->load(['pet', 'user']));
    }

    public function reject(Request $request, AdoptionRequest $adoptionRequest)
    {
        if (! $request->user()->isAdmin() && ! $request->user()->isShelter()) {
            abort(403);
        }

        $adoptionRequest->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($adoptionRequest->pet->status === 'pending') {
            $adoptionRequest->pet->update(['status' => 'available']);
        }

        return new AdoptionRequestResource($adoptionRequest->fresh()->load(['pet', 'user']));
    }
}

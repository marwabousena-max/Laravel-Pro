<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetResource;
use App\Models\Favorite;
use App\Models\Pet;
use Illuminate\Http\Request;

class FavoriteApiController extends Controller
{
    public function index(Request $request)
    {
        $pets = Pet::with('shelter')
            ->withCount('favorites')
            ->whereHas('favorites', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->latest()
            ->paginate(12);

        return PetResource::collection($pets);
    }

    public function toggle(Request $request, Pet $pet)
    {
        $favorite = Favorite::where('pet_id', $pet->id)
            ->where('user_id', $request->user()->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return response()->json([
                'message' => 'Removed from favorites.',
                'favorite' => false,
            ]);
        }

        Favorite::create([
            'pet_id' => $pet->id,
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Added to favorites.',
            'favorite' => true,
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Pet;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $pets = Pet::with('shelter')
            ->withCount('favorites')
            ->whereHas('favorites', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            })
            ->orderByDesc('id')
            ->get();

        return view('favorites.index', compact('pets'));
    }

    public function toggle(Request $request, Pet $pet)
    {
        $user = $request->user();

        if (!$user || !$user->isUser()) {
            abort(403, 'Only users and admins can use favorites.');
        }

        $favorite = Favorite::where('pet_id', $pet->id)
            ->where('user_id', $user->id)
            ->first();

        if ($favorite) {
            $favorite->delete();

            return back()->with('success', $pet->name . ' removed from favorites.');
        }

        Favorite::create([
            'pet_id' => $pet->id,
            'user_id' => $user->id,
        ]);

        return back()->with('success', $pet->name . ' added to favorites.');
    }
}
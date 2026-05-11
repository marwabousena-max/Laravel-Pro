<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PetResource;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PetApiController extends Controller
{
    public function index()
    {
        $pets = Pet::with('shelter')
            ->withCount(['medicalRecords', 'favorites'])
            ->latest()
            ->get();

        return PetResource::collection($pets);
    }

    public function show(Pet $pet)
    {
        $pet->load(['shelter', 'medicalRecords']);
        $pet->loadCount(['medicalRecords', 'favorites']);

        return new PetResource($pet);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            return response()->json([
                'message' => 'Only shelter or admin can add pets.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'gender' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'shelter_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    return $query->where('role', 'shelter');
                }),
            ],
        ]);

        $pet = new Pet();

        $pet->name = $data['name'];
        $pet->breed = $data['breed'] ?? null;
        $pet->age = $data['age'] ?? null;
        $pet->gender = $data['gender'] ?? null;
        $pet->status = $data['status'] ?? 'available';
        $pet->description = $data['description'] ?? null;

        $petType = $data['species'] ?? $data['type'] ?? null;

        if (Schema::hasColumn('pets', 'species')) {
            $pet->species = $petType;
        }

        if (Schema::hasColumn('pets', 'type')) {
            $pet->type = $petType;
        }

        if (Schema::hasColumn('pets', 'shelter_id')) {
            if ($user->role === 'shelter') {
                $pet->shelter_id = $user->id;
            }

            if ($user->role === 'admin') {
                $pet->shelter_id = $data['shelter_id'] ?? $user->id;
            }
        }

        $pet->save();

        $pet->load('shelter');
        $pet->loadCount(['medicalRecords', 'favorites']);

        return response()->json([
            'message' => 'Pet created successfully.',
            'data' => new PetResource($pet),
        ], 201);
    }

    public function update(Request $request, Pet $pet)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            return response()->json([
                'message' => 'Only shelter or admin can update pets.'
            ], 403);
        }

        if ($user->role === 'shelter' && $pet->shelter_id !== $user->id) {
            return response()->json([
                'message' => 'Shelters can only update their own pets.'
            ], 403);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'gender' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        if (isset($data['name'])) {
            $pet->name = $data['name'];
        }

        $pet->breed = $data['breed'] ?? $pet->breed;
        $pet->age = $data['age'] ?? $pet->age;
        $pet->gender = $data['gender'] ?? $pet->gender;
        $pet->status = $data['status'] ?? $pet->status;
        $pet->description = $data['description'] ?? $pet->description;

        $petType = $data['species'] ?? $data['type'] ?? null;

        if ($petType) {
            if (Schema::hasColumn('pets', 'species')) {
                $pet->species = $petType;
            }

            if (Schema::hasColumn('pets', 'type')) {
                $pet->type = $petType;
            }
        }

        $pet->save();

        $pet->load('shelter');
        $pet->loadCount(['medicalRecords', 'favorites']);

        return response()->json([
            'message' => 'Pet updated successfully.',
            'data' => new PetResource($pet),
        ]);
    }

    public function destroy(Pet $pet)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            return response()->json([
                'message' => 'Only shelter or admin can archive pets.'
            ], 403);
        }

        if ($user->role === 'shelter' && $pet->shelter_id !== $user->id) {
            return response()->json([
                'message' => 'Shelters can only archive their own pets.'
            ], 403);
        }

        $pet->delete();

        return response()->json([
            'message' => 'Pet archived successfully.'
        ]);
    }
}
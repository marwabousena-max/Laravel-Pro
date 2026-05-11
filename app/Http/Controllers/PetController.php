<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');

        $query = Pet::with([
            'shelter',
            'favorites' => function ($favoriteQuery) use ($user) {
                $favoriteQuery->where('user_id', $user?->id);
            },
        ])->withCount('favorites');

        if ($user && $user->role === 'shelter' && Schema::hasColumn('pets', 'shelter_id')) {
            $query->where('shelter_id', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('type', 'like', '%' . $search . '%')
                    ->orWhere('species', 'like', '%' . $search . '%')
                    ->orWhere('breed', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            });
        }

        $pets = $query->orderByDesc('id')->get();

        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $this->allowShelterOrAdmin();

        $shelters = collect();

        if (Auth::user()->role === 'admin') {
            $shelters = User::where('role', 'shelter')
                ->orderBy('name')
                ->get();
        }

        return view('pets.create', compact('shelters'));
    }

    public function store(Request $request)
    {
        $this->allowShelterOrAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'gender' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'shelter_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    return $query->where('role', 'shelter');
                }),
            ],
        ]);

        $user = Auth::user();

        if (
            Schema::hasColumn('pets', 'shelter_id')
            && $user->role === 'admin'
            && !$request->filled('shelter_id')
        ) {
            return back()
                ->withErrors(['shelter_id' => 'Please choose a shelter for this pet.'])
                ->withInput();
        }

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
                $pet->shelter_id = $data['shelter_id'] ?? null;
            }
        }

        if ($request->hasFile('image') && Schema::hasColumn('pets', 'image')) {
            $pet->image = $request->file('image')->store('pets', 'public');
        }

        $pet->save();

        $this->syncPetMedicalRecord($pet);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet added successfully.');
    }

    public function show($id)
    {
        $userId=Auth::id();
        $pet = Pet::with([
            'shelter',
            'medicalRecords',
            'adoptionRequests.user',
            'favorites' => function ($favoriteQuery) use ($userId){
                $favoriteQuery->where('user_id',$userId);
            },
        ])
            ->withCount('favorites')
            ->findOrFail($id);

        $this->allowShelterToViewOwnPetOnly($pet);

        return view('pets.show', compact('pet'));
    }

    public function edit($id)
    {
        $this->allowShelterOrAdmin();

        $pet = Pet::findOrFail($id);

        $this->allowShelterToManageOwnPetOnly($pet);

        $shelters = collect();

        if (Auth::user()->role === 'admin') {
            $shelters = User::where('role', 'shelter')
                ->orderBy('name')
                ->get();
        }

        return view('pets.edit', compact('pet', 'shelters'));
    }

    public function update(Request $request, $id)
    {
        $this->allowShelterOrAdmin();

        $pet = Pet::findOrFail($id);

        $this->allowShelterToManageOwnPetOnly($pet);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'species' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'breed' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0'],
            'gender' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'shelter_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) {
                    return $query->where('role', 'shelter');
                }),
            ],
        ]);

        $user = Auth::user();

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

        if (
            Schema::hasColumn('pets', 'shelter_id')
            && $user->role === 'admin'
            && $request->filled('shelter_id')
        ) {
            $pet->shelter_id = $data['shelter_id'];
        }

        if ($request->hasFile('image') && Schema::hasColumn('pets', 'image')) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }

            $pet->image = $request->file('image')->store('pets', 'public');
        }

        $pet->save();

        $this->syncPetMedicalRecord($pet);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet updated successfully.');
    }

    public function destroy($id)
    {
        $this->allowShelterOrAdmin();

        $pet = Pet::findOrFail($id);

        $this->allowShelterToManageOwnPetOnly($pet);

        $pet->delete();

        return redirect()
            ->route('pets.index')
            ->with('success', 'Pet archived successfully.');
    }

    public function archived()
    {
        $this->allowShelterOrAdmin();

        $user = Auth::user();

        $query = Pet::onlyTrashed()
            ->with('shelter')
            ->withCount('favorites');

        if ($user->role === 'shelter' && Schema::hasColumn('pets', 'shelter_id')) {
            $query->where('shelter_id', $user->id);
        }

        $pets = $query->orderByDesc('id')->get();

        return view('pets.archived', compact('pets'));
    }

    public function restore($id)
    {
        $this->allowShelterOrAdmin();

        $pet = Pet::onlyTrashed()->findOrFail($id);

        $this->allowShelterToManageOwnPetOnly($pet);

        $pet->restore();

        return redirect()
            ->route('pets.archived')
            ->with('success', 'Pet restored successfully.');
    }

    private function allowShelterOrAdmin(): void
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            abort(403, 'Only shelter or admin can access this page.');
        }
    }

    private function allowShelterToManageOwnPetOnly(Pet $pet): void
    {
        $user = Auth::user();

        if (
            $user
            && $user->role === 'shelter'
            && Schema::hasColumn('pets', 'shelter_id')
            && $pet->shelter_id !== $user->id
        ) {
            abort(403, 'Shelters can only manage their own pets.');
        }
    }

    private function allowShelterToViewOwnPetOnly(Pet $pet): void
    {
        $user = Auth::user();

        if (
            $user
            && $user->role === 'shelter'
            && Schema::hasColumn('pets', 'shelter_id')
            && $pet->shelter_id !== $user->id
        ) {
            abort(403, 'Shelters can only view their own pets.');
        }
    }

    private function syncPetMedicalRecord(Pet $pet): void
    {
        if (!Schema::hasTable('medical_records')) {
            return;
        }

        $pet->loadMissing('shelter');

        $type = $pet->type ?? $pet->species ?? 'N/A';
        $breed = $pet->breed ?? 'N/A';
        $age = $pet->age ?? 'N/A';
        $gender = $pet->gender ?? 'N/A';
        $status = $pet->status ?? 'available';
        $shelter = $pet->shelter?->shelter_name ?? $pet->shelter?->name ?? 'Not assigned';
        $description = $pet->description ?? 'No description';

        $medicalDescription =
            "Pet Name: {$pet->name}\n" .
            "Shelter: {$shelter}\n" .
            "Type: {$type}\n" .
            "Breed: {$breed}\n" .
            "Age: {$age}\n" .
            "Gender: {$gender}\n" .
            "Status: {$status}\n" .
            "Description: {$description}";

        $pet->medicalRecords()->updateOrCreate(
            [
                'title' => 'Pet Information',
            ],
            [
                'description' => $medicalDescription,
                'record_date' => now()->toDateString(),
            ]
        );
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function store(Request $request, Pet $pet)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            abort(403, 'Only shelter or admin can add medical records.');
        }

        if ($user->role === 'shelter' && $pet->shelter_id !== $user->id) {
            abort(403, 'Shelters can only add records to their own pets.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'record_date' => ['nullable', 'date'],
        ]);

        MedicalRecord::create([
            'pet_id' => $pet->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'record_date' => $data['record_date'] ?? now()->toDateString(),
        ]);

        return back()->with('success', 'Medical record added successfully.');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['shelter', 'admin'], true)) {
            abort(403, 'Only shelter or admin can delete medical records.');
        }

        if ($user->role === 'shelter' && $medicalRecord->pet->shelter_id !== $user->id) {
            abort(403, 'Shelters can only delete records from their own pets.');
        }

        $medicalRecord->delete();

        return back()->with('success', 'Medical record deleted successfully.');
    }
}
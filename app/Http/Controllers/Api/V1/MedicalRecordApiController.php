<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MedicalRecordResource;
use App\Models\MedicalRecord;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MedicalRecordApiController extends Controller
{
    public function index(Pet $pet)
    {
        return MedicalRecordResource::collection($pet->medicalRecords()->latest()->get());
    }

    public function store(Request $request, Pet $pet)
    {
        if (! $request->user()->isAdmin() && ! $request->user()->isShelter()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'record_date' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'max:4096'],
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment'] = $request->file('attachment')->store('medical-records', 'public');
        }

        $validated['pet_id'] = $pet->id;
        $validated['created_by'] = $request->user()->id;

        $record = MedicalRecord::create($validated);

        return new MedicalRecordResource($record);
    }

    public function destroy(Request $request, MedicalRecord $medicalRecord)
    {
        if (! $request->user()->isAdmin() && ! $request->user()->isShelter()) {
            abort(403);
        }

        if ($medicalRecord->attachment) {
            Storage::disk('public')->delete($medicalRecord->attachment);
        }

        $medicalRecord->delete();

        return response()->json(['message' => 'Medical record deleted.']);
    }
}

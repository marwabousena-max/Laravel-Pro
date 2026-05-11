<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionRequestController extends Controller
{
    public function index()
    {
        $requests = AdoptionRequest::with(['pet', 'user'])
            ->orderByDesc('id')
            ->get();

        return view('adoption-requests', compact('requests'));
    }

    public function store(Request $request, Pet $pet)
    {
        $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        AdoptionRequest::create([
            'pet_id' => $pet->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'message' => $request->message,
        ]);

        return redirect()->route('pets.show', $pet->id);
    }

    public function approve($id)
    {
        $adoptionRequest = AdoptionRequest::with('pet')->findOrFail($id);

        $adoptionRequest->status = 'approved';
        $adoptionRequest->save();

        if ($adoptionRequest->pet) {
            $adoptionRequest->pet->status = 'adopted';
            $adoptionRequest->pet->save();

            $adoptionRequest->pet->medicalRecords()->updateOrCreate(
                [
                    'title' => 'Adoption Status Update',
                ],
                [
                    'description' => 'This pet adoption request was approved. Pet status changed to adopted.',
                    'record_date' => now()->toDateString(),
                ]
            );
        }

        return redirect()->route('adoption.index');
    }

    public function reject($id)
    {
        $adoptionRequest = AdoptionRequest::findOrFail($id);

        $adoptionRequest->status = 'rejected';
        $adoptionRequest->save();

        return redirect()->route('adoption.index');
    }
}
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AdoptionRequest;
use App\Models\Favorite;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\User;

class AdminDashboardApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'total_users' => User::count(),
            'normal_users' => User::where('role', 'user')->count(),
            'total_shelters' => User::where('role', 'shelter')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_pets' => Pet::count(),
            'available_pets' => Pet::where('status', 'available')->count(),
            'adoption_requests' => AdoptionRequest::count(),
            'medical_records' => MedicalRecord::count(),
            'favorites' => Favorite::count(),
        ]);
    }
}
<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ProfileController;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return redirect('/');
})->name('dashboard');

Route::get('/user-dashboard', function () {
    return view('welcome');
})->middleware(['auth', 'role:user,shelter,admin'])->name('user.dashboard');

Route::get('/shelter-dashboard', function () {
    return view('shelter-dashboard');
})->middleware(['auth', 'role:shelter,admin'])->name('shelter.dashboard');

Route::get('/admin-dashboard', function () {
    return view('admin-dashboard');
})->middleware(['auth', 'role:admin'])->name('admin.dashboard');

Route::get('/register', [RegisterController::class, 'show'])
    ->middleware('guest')
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->middleware('guest');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/fix-medical-records', function () {
    if (!Schema::hasTable('medical_records')) {
        return 'medical_records table does not exist. Run php artisan migrate first.';
    }

    $pets = Pet::all();

    foreach ($pets as $pet) {
        $type = $pet->type ?? $pet->species ?? 'N/A';
        $breed = $pet->breed ?? 'N/A';
        $age = $pet->age ?? 'N/A';
        $gender = $pet->gender ?? 'N/A';
        $status = $pet->status ?? 'available';
        $description = $pet->description ?? 'No description';

        $medicalDescription =
            "Pet Name: {$pet->name}\n" .
            "Type: {$type}\n" .
            "Breed: {$breed}\n" .
            "Age: {$age}\n" .
            "Gender: {$gender}\n" .
            "Status: {$status}\n" .
            "Description: {$description}";

        DB::table('medical_records')->updateOrInsert(
            [
                'pet_id' => $pet->id,
                'title' => 'Pet Information',
            ],
            [
                'description' => $medicalDescription,
                'record_date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    return 'Medical records created/updated for ' . $pets->count() . ' pets.';
})->middleware(['auth', 'role:shelter,admin']);

Route::get('/pets-records', function (Request $request) {
    $status = $request->query('status');

    $pets = Pet::query()
        ->when($status, function ($query) use ($status) {
            $query->where('status', 'like', '%' . $status . '%');
        })
        ->orderByDesc('id')
        ->get();

    return view('pets-records', [
        'pets' => $pets,
        'status' => $status,
    ]);
})->middleware(['auth', 'role:shelter,admin'])->name('pets-records');

Route::get('/pets', [PetController::class, 'index'])
    ->middleware(['auth', 'role:user,shelter,admin'])
    ->name('pets.index');

Route::get('/pets/{id}', [PetController::class, 'show'])
    ->middleware(['auth', 'role:user,shelter,admin'])
    ->whereNumber('id')
    ->name('pets.show');

Route::get('/pets/create', [PetController::class, 'create'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->name('pets.create');

Route::post('/pets', [PetController::class, 'store'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->name('pets.store');

Route::get('/pets/{id}/edit', [PetController::class, 'edit'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->whereNumber('id')
    ->name('pets.edit');

Route::put('/pets/{id}', [PetController::class, 'update'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->whereNumber('id')
    ->name('pets.update');

Route::delete('/pets/{id}', [PetController::class, 'destroy'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->whereNumber('id')
    ->name('pets.destroy');

Route::get('/pets/archived', [PetController::class, 'archived'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->name('pets.archived');

Route::post('/pets/{id}/restore', [PetController::class, 'restore'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->whereNumber('id')
    ->name('pets.restore');

Route::post('/pets/{pet}/medical-records', [MedicalRecordController::class, 'store'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->name('medical-records.store');

Route::delete('/medical-records/{medicalRecord}', [MedicalRecordController::class, 'destroy'])
    ->middleware(['auth', 'role:shelter,admin'])
    ->name('medical-records.destroy');

Route::get('/adoption-requests', [AdoptionRequestController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('adoption.index');

Route::post('/adoption-requests/{id}/approve', [AdoptionRequestController::class, 'approve'])
    ->middleware(['auth', 'role:admin'])
    ->whereNumber('id')
    ->name('adoption.approve');

Route::post('/adoption-requests/{id}/reject', [AdoptionRequestController::class, 'reject'])
    ->middleware(['auth', 'role:admin'])
    ->whereNumber('id')
    ->name('adoption.reject');

Route::post('/pets/{pet}/adoption-request', [AdoptionRequestController::class, 'store'])
    ->middleware(['auth', 'role:user'])
    ->whereNumber('pet')
    ->name('adoption.store');

Route::get('/react', function () {
    return view('petfam-react');
});

Route::get('/favorites', [FavoriteController::class, 'index'])
    ->middleware(['auth', 'role:user,admin'])
    ->name('favorites.index');

Route::post('/pets/{pet}/favorite', [FavoriteController::class, 'toggle'])
    ->middleware(['auth', 'role:user,admin'])
    ->whereNumber('pet')
    ->name('favorites.toggle');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Details - PetFam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ $pet->name }} 🐾</h1>

        <div>
            <a href="{{ route('pets.index') }}" class="btn btn-secondary">Back to Pets</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">

            @if($pet->image)
                <img
                    src="{{ asset('storage/' . $pet->image) }}"
                    class="img-fluid rounded mb-4"
                    style="max-height: 360px; width: 100%; object-fit: cover;"
                    alt="{{ $pet->name }}"
                >
            @endif

            <p><strong>Status:</strong> {{ $pet->status ?? 'available' }}</p>

            <p>
                <strong>Shelter:</strong>
                {{ $pet->shelter?->shelter_name ?? $pet->shelter?->name ?? 'Not assigned' }}
            </p>

            <p><strong>Type:</strong> {{ $pet->type ?? $pet->species ?? 'N/A' }}</p>
            <p><strong>Breed:</strong> {{ $pet->breed ?? 'N/A' }}</p>
            <p><strong>Age:</strong> {{ $pet->age ?? 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $pet->gender ?? 'N/A' }}</p>

            <p class="mt-3">
                {{ $pet->description ?? 'No description available.' }}
            </p>

            @auth
                @if(in_array(auth()->user()->role, ['user', 'admin'], true))
                    @php
                        $isFavorite = $pet->relationLoaded('favorites')
                            ? $pet->favorites->isNotEmpty()
                            : false;
                    @endphp

                    @if(\Illuminate\Support\Facades\Route::has('favorites.toggle'))
                        <form method="POST" action="{{ route('favorites.toggle', $pet->id) }}" class="mt-3">
                            @csrf

                            <button type="submit" class="btn btn-warning">
                                {{ $isFavorite ? 'Remove from Favorites' : 'Add to Favorites' }}
                            </button>

                            <span class="ms-2 text-muted">
                                {{ $pet->favorites_count ?? 0 }} users saved this pet
                            </span>
                        </form>
                    @endif
                @endif
            @endauth

        </div>
    </div>

    @auth
        @if(in_array(auth()->user()->role, ['user', 'admin'], true))
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h3 class="mb-3">Request Adoption</h3>

                    <form method="POST" action="{{ route('adoption.store', $pet->id) }}">
                        @csrf

                        <div class="mb-3">
                            <textarea
                                name="message"
                                class="form-control"
                                rows="4"
                                placeholder="Write a message for the adoption request"
                            >{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-dark">
                            Request Adoption
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(in_array(auth()->user()->role, ['shelter', 'admin'], true))
            @php
                $medicalStoreRoute = null;

                if (\Illuminate\Support\Facades\Route::has('medical-records.store')) {
                    $medicalStoreRoute = 'medical-records.store';
                } elseif (\Illuminate\Support\Facades\Route::has('medical.store')) {
                    $medicalStoreRoute = 'medical.store';
                }
            @endphp

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h3 class="mb-3">Add Medical Record</h3>

                    @if($medicalStoreRoute)
                        <form method="POST" action="{{ route($medicalStoreRoute, $pet->id) }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input
                                    type="text"
                                    name="title"
                                    class="form-control"
                                    placeholder="Medical record title"
                                    value="{{ old('title') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Record Date</label>
                                <input
                                    type="date"
                                    name="record_date"
                                    class="form-control"
                                    value="{{ old('record_date') }}"
                                >
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea
                                    name="description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Medical details"
                                >{{ old('description') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-dark">
                                Add Medical Record
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            Medical record store route is missing. Add the medical record route in web.php.
                        </div>
                    @endif
                </div>
            </div>
        @endif
    @else
        <div class="alert alert-info">
            You need to register first to request adoption or view your account features.
            <a href="{{ route('register') }}">Register here</a>
        </div>
    @endauth

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h3 class="mb-3">Medical Records</h3>

            @forelse($pet->medicalRecords as $record)
                <div class="border rounded p-3 mb-3">
                    <h5 class="mb-1">{{ $record->title }}</h5>

                    <p class="mb-1" style="white-space: pre-line;">
                        {{ $record->description ?? 'No details added.' }}
                    </p>

                    <small class="text-muted">
                        Date: {{ $record->record_date ?? 'N/A' }}
                    </small>

                    @auth
                        @if(in_array(auth()->user()->role, ['shelter', 'admin'], true))
                            @php
                                $medicalDestroyRoute = null;

                                if (\Illuminate\Support\Facades\Route::has('medical-records.destroy')) {
                                    $medicalDestroyRoute = 'medical-records.destroy';
                                } elseif (\Illuminate\Support\Facades\Route::has('medical.destroy')) {
                                    $medicalDestroyRoute = 'medical.destroy';
                                }
                            @endphp

                            @if($medicalDestroyRoute)
                                <form
                                    method="POST"
                                    action="{{ route($medicalDestroyRoute, $record->id) }}"
                                    class="mt-2"
                                    onsubmit="return confirm('Delete this medical record?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete Record
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-muted mb-0">No medical records yet.</p>
            @endforelse
        </div>
    </div>

</div>

</body>
</html>
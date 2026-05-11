<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Favorites - PetFam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Favorite Pets</h1>

        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Home</a>
            <a href="{{ route('pets.index') }}" class="btn btn-dark btn-sm">All Pets</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($pets as $pet)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($pet->image)
                        <img
                            src="{{ asset('storage/' . $pet->image) }}"
                            class="card-img-top"
                            style="height: 220px; object-fit: cover;"
                            alt="{{ $pet->name }}"
                        >
                    @endif

                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">
                            {{ $pet->status ?? 'available' }}
                        </span>

                        <h5 class="card-title">
                            <a href="{{ route('pets.show', $pet->id) }}">
                                {{ $pet->name }}
                            </a>
                        </h5>

                        <p>
                            <strong>Shelter:</strong>
                            {{ $pet->shelter?->shelter_name ?? $pet->shelter?->name ?? 'Not assigned' }}
                        </p>

                        <p>
                            <strong>Type:</strong>
                            {{ $pet->type ?? $pet->species ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Breed:</strong>
                            {{ $pet->breed ?? 'N/A' }}
                        </p>

                        <p>
                            <strong>Age:</strong>
                            {{ $pet->age ?? 'N/A' }}
                        </p>

                        <p>
                            {{ $pet->description ?? 'No description available.' }}
                        </p>

                        <a href="{{ route('pets.show', $pet->id) }}" class="btn btn-dark btn-sm">
                            View Pet
                        </a>

                        <form method="POST" action="{{ route('favorites.toggle', $pet->id) }}" style="display:inline;">
                            @csrf

                            <button type="submit" class="btn btn-warning btn-sm">
                                Remove Favorite
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    You have not added any favorite pets yet.
                </div>
            </div>
        @endforelse
    </div>

</body>
</html>
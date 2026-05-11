<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pets - PetFam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Pets</h1>

        <div>
            <a href="/" class="btn btn-outline-dark btn-sm">Home</a>

            @auth
                @if(in_array(auth()->user()->role, ['user', 'admin']))
                    <a href="{{ route('favorites.index') }}" class="btn btn-warning btn-sm">
                        My Favorites
                    </a>
                @endif

                @if(in_array(auth()->user()->role, ['shelter', 'admin']))
                    <a href="{{ route('pets.create') }}" class="btn btn-success btn-sm">Add Pet</a>
                    <a href="{{ route('pets.archived') }}" class="btn btn-secondary btn-sm">Archived Pets</a>
                    <a href="{{ route('pets-records') }}" class="btn btn-outline-secondary btn-sm">Pets Records</a>
                @endif
            @endauth
        </div>
    </div>

    <form method="GET" action="{{ route('pets.index') }}" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                placeholder="Search by name, type, breed, or status..."
                value="{{ request('search') }}"
                class="form-control"
            >

            <button type="submit" class="btn btn-dark">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('pets.index') }}" class="btn btn-outline-secondary">
                    Clear
                </a>
            @endif
        </div>
    </form>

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
                            <strong>Gender:</strong>
                            {{ $pet->gender ?? 'N/A' }}
                        </p>

                        <p>
                            {{ $pet->description ?? 'No description available.' }}
                        </p>

                        <p class="text-muted small mb-2">
                            {{ $pet->favorites_count ?? 0 }} users saved this pet
                        </p>

                        <a href="{{ route('pets.show', $pet->id) }}" class="btn btn-dark btn-sm">
                            View Pet
                        </a>

                        @auth
                            @if(in_array(auth()->user()->role, ['user', 'admin']))
                                @php
                                    $isFavorite = $pet->relationLoaded('favorites')
                                        ? $pet->favorites->isNotEmpty()
                                        : false;
                                @endphp

                                <form
                                    method="POST"
                                    action="{{ route('favorites.toggle', $pet->id) }}"
                                    style="display:inline;"
                                >
                                    @csrf

                                    <button type="submit" class="btn btn-warning btn-sm">
                                        {{ $isFavorite ? 'Remove Favorite' : 'Add Favorite' }}
                                    </button>
                                </form>
                            @endif

                            @if(in_array(auth()->user()->role, ['shelter', 'admin']))
                                <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('pets.destroy', $pet->id) }}"
                                    style="display:inline;"
                                    onsubmit="return confirm('Archive this pet?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Archive
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No pets found.
                </div>
            </div>
        @endforelse
    </div>

</body>
</html>
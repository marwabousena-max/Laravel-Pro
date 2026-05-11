<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Archived Pets - PetFam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Archived Pets</h1>

        <div>
            <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">Home</a>
            <a href="{{ route('pets.index') }}" class="btn btn-dark btn-sm">Back to Pets</a>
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
                        <h5 class="card-title">{{ $pet->name }}</h5>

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
                            <strong>Status:</strong>
                            {{ $pet->status ?? 'available' }}
                        </p>

                        <p class="text-muted">
                            Archived at: {{ $pet->deleted_at?->format('Y-m-d H:i') ?? 'N/A' }}
                        </p>

                        <form
                            method="POST"
                            action="{{ route('pets.restore', $pet->id) }}"
                            onsubmit="return confirm('Restore this pet?')"
                        >
                            @csrf

                            <button type="submit" class="btn btn-success btn-sm">
                                Restore Pet
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No archived pets found.
                </div>
            </div>
        @endforelse
    </div>

</body>
</html>
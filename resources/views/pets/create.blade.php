<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Pet - PetFam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add New Pet</h1>
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">Back to Pets</a>
    </div>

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

    <form method="POST" action="{{ route('pets.store') }}" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf

        @auth
            @if(auth()->user()->role === 'shelter')
                <div class="mb-3">
                    <label class="form-label">Shelter Name</label>
                    <input
                        type="text"
                        class="form-control"
                        value="{{ auth()->user()->shelter_name ?? auth()->user()->name }}"
                        readonly
                    >
                </div>
            @endif

            @if(auth()->user()->role === 'admin')
                <div class="mb-3">
                    <label for="shelter_id" class="form-label">Shelter</label>

                    <select name="shelter_id" id="shelter_id" class="form-control" required>
                        <option value="">Choose shelter</option>

                        @foreach($shelters ?? [] as $shelter)
                            <option value="{{ $shelter->id }}" {{ old('shelter_id') == $shelter->id ? 'selected' : '' }}>
                                {{ $shelter->shelter_name ?? $shelter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        @endauth

        <div class="mb-3">
            <label for="name" class="form-label">Pet Name</label>
            <input
                id="name"
                type="text"
                name="name"
                placeholder="Pet name"
                value="{{ old('name') }}"
                class="form-control"
                required
            >
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input
                id="type"
                type="text"
                name="type"
                placeholder="Example: Dog, Cat"
                value="{{ old('type') }}"
                class="form-control"
            >
        </div>

        <div class="mb-3">
            <label for="breed" class="form-label">Breed</label>
            <input
                id="breed"
                type="text"
                name="breed"
                placeholder="Example: Golden Retriever"
                value="{{ old('breed') }}"
                class="form-control"
            >
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input
                id="age"
                type="number"
                name="age"
                placeholder="Age"
                value="{{ old('age') }}"
                class="form-control"
                min="0"
            >
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <select name="gender" id="gender" class="form-control">
                <option value="">Choose gender</option>
                <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-control">
                <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="adopted" {{ old('status') === 'adopted' ? 'selected' : '' }}>Adopted</option>
                <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Pet description"
                class="form-control"
                rows="4"
            >{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Pet Image</label>
            <input
                id="image"
                type="file"
                name="image"
                class="form-control"
            >
        </div>

        <button type="submit" class="btn btn-success">
            Save Pet
        </button>
    </form>

</body>
</html>
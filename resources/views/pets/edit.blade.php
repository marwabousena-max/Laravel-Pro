<!DOCTYPE html>
<html>
<head>
    <title>Edit Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h1>Edit Pet </h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="/pets/{{ $pet->id }}" enctype="multipart/form-data" class="card p-4">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ old('name', $pet->name) }}" class="form-control mb-3">
    <input type="text" name="type" value="{{ old('type', $pet->type) }}" class="form-control mb-3">
    <input type="number" name="age" value="{{ old('age', $pet->age) }}" class="form-control mb-3">

    <select name="status" class="form-control mb-3">
        @foreach(['available', 'pending', 'adopted', 'archived'] as $status)
            <option value="{{ $status }}" @selected(old('status', $pet->status ?? 'available') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>

    <textarea name="description" class="form-control mb-3">{{ old('description', $pet->description) }}</textarea>

    @if($pet->image)
        <img src="{{ asset('storage/'.$pet->image) }}" style="max-height:180px; object-fit:cover;" class="rounded mb-3" alt="{{ $pet->name }}">
    @endif

    <input type="file" name="image" class="form-control mb-3">

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="/pets" class="btn btn-secondary mt-2">Back</a>
</form>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Properties</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            Admin Dashboard
        </a>

        <div class="ms-auto">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light me-2">
                Dashboard
            </a>

            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                Add Property
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manage Properties</h2>
            <p class="text-muted mb-0">Edit, delete and manage all real estate listings.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Listing</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th>City</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($properties as $property)
                            <tr>
                                <td>
                                    @if($property->images->count() > 0)
                                        <img src="{{ asset('storage/' . $property->images->first()->image) }}"
                                             style="width: 80px; height: 60px; object-fit: cover;"
                                             class="rounded">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>

                                <td class="fw-bold">
                                    {{ $property->title }}
                                </td>

                                <td>
                                    {{ ucfirst($property->property_type) }}
                                </td>

                                <td>
                                    @if($property->listing_type === 'sale')
                                        <span class="badge bg-success">Sale</span>
                                    @else
                                        <span class="badge bg-primary">Rent</span>
                                    @endif
                                </td>

                                <td>
                                    @if($property->status === 'available')
                                        <span class="badge bg-info">Available</span>
                                    @elseif($property->status === 'sold')
                                        <span class="badge bg-danger">Sold</span>
                                    @else
                                        <span class="badge bg-secondary">Rented</span>
                                    @endif
                                </td>

                                <td>
                                    {{ number_format($property->price) }} TL
                                </td>

                                <td>
                                    {{ $property->city }}
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('properties.show', $property->id) }}"
                                           class="btn btn-outline-primary btn-sm">
                                            View
                                        </a>

                                        <a href="{{ route('properties.edit', $property->id) }}"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('properties.destroy', $property->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this property?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">
            Admin Dashboard
        </a>

        <div class="ms-auto">
            <a href="{{ route('properties.index') }}" class="btn btn-outline-light me-2">
                Website
            </a>

            <a href="{{ route('properties.create') }}" class="btn btn-primary">
                Add Property
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-muted">Manage properties, messages and system statistics.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="text-muted">Total Properties</h6>
                    <h2 class="fw-bold">{{ $totalProperties }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="text-muted">For Sale</h6>
                    <h2 class="fw-bold text-primary">{{ $saleProperties }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="text-muted">For Rent</h6>
                    <h2 class="fw-bold text-success">{{ $rentProperties }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <h6 class="text-muted">Messages</h6>
                    <h2 class="fw-bold text-warning">{{ $totalMessages }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <a href="{{ route('admin.properties') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold">Manage Properties</h4>
                        <p class="text-muted mb-0">View, edit and delete properties.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('properties.create') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold">Add Property</h4>
                        <p class="text-muted mb-0">Create a new property listing.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('messages.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body text-center p-4">
                        <h4 class="fw-bold">View Messages</h4>
                        <p class="text-muted mb-0">Read messages from users.</p>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <!-- Status Statistics -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="alert alert-info rounded-4">
                Available Properties: <strong>{{ $availableProperties }}</strong>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-danger rounded-4">
                Sold Properties: <strong>{{ $soldProperties }}</strong>
            </div>
        </div>

        <div class="col-md-4">
            <div class="alert alert-success rounded-4">
                Rented Properties: <strong>{{ $rentedProperties }}</strong>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <!-- Latest Properties -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Latest Properties</h4>

                    @if($latestProperties->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($latestProperties as $property)
                                <a href="{{ route('properties.show', $property->id) }}"
                                   class="list-group-item list-group-item-action">
                                    <strong>{{ $property->title }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ ucfirst($property->listing_type) }} - {{ number_format($property->price) }} TL
                                    </small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No properties yet.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Latest Messages -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Latest Messages</h4>

                    @if($latestMessages->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($latestMessages as $message)
                                <div class="list-group-item">
                                    <strong>{{ $message->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $message->property->title ?? 'Property deleted' }}
                                    </small>
                                    <p class="mb-0 mt-2">
                                        {{ \Illuminate\Support\Str::limit($message->message, 70) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">No messages yet.</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0 text-white-50">
            © 2026 Real Estate Admin Panel
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
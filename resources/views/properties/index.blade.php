<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>3bdoEmlak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 76px;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
                url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            min-height: 420px;
            display: flex;
            align-items: center;
            color: white;
        }

        .search-box {
            margin-top: -60px;
            position: relative;
            z-index: 10;
        }

        .property-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: 0.3s;
        }

        .property-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .property-img {
            height: 240px;
            object-fit: cover;
        }

        .badge-type {
            position: absolute;
            top: 15px;
            left: 15px;
        }

        .price {
            color: #0d6efd;
            font-weight: bold;
            font-size: 22px;
        }

        .feature-box {
            background: #f1f4f8;
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('properties.index') }}">
                3bdoEmlak
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                    <li class="nav-item">
                        <a href="{{ route('properties.index') }}" class="nav-link active">
                            Properties
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('properties.index', ['listing_type' => 'sale']) }}" class="nav-link">
                            For Sale
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('properties.index', ['listing_type' => 'rent']) }}" class="nav-link">
                            For Rent
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            About
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle fw-semibold text-primary" href="#" role="button"
                                    data-bs-toggle="dropdown">
                                    Admin Panel
                                </a>

                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            Dashboard
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="{{ route('messages.index') }}">
                                            Messages
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="{{ route('properties.create') }}">
                                            Add Property
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        <li class="nav-item">
                            <span class="nav-link text-success fw-semibold">
                                {{ auth()->user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('user.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('user.login') }}" class="nav-link">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('user.register') }}" class="btn btn-outline-primary">
                                Register
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Find Your Dream Home</h1>
            <p class="lead mt-3">
                Discover houses, apartments, villas and lands for sale or rent.
            </p>
        </div>
    </section>

    <!-- Search Box -->
    <div class="container search-box">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <form action="{{ route('properties.index') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-md-3">
                            <input type="text" name="city" class="form-control form-control-lg" placeholder="City"
                                value="{{ request('city') }}">
                        </div>

                        <div class="col-md-3">
                            <select name="property_type" class="form-select form-select-lg">
                                <option value="">Property Type</option>

                                <option value="apartment" {{ request('property_type') == 'apartment' ? 'selected' : '' }}>
                                    Apartment
                                </option>

                                <option value="villa" {{ request('property_type') == 'villa' ? 'selected' : '' }}>
                                    Villa
                                </option>

                                <option value="land" {{ request('property_type') == 'land' ? 'selected' : '' }}>
                                    Land
                                </option>

                                <option value="shop" {{ request('property_type') == 'shop' ? 'selected' : '' }}>
                                    Shop
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="listing_type" class="form-select form-select-lg">
                                <option value="">Listing Type</option>

                                <option value="sale" {{ request('listing_type') == 'sale' ? 'selected' : '' }}>
                                    Sale
                                </option>

                                <option value="rent" {{ request('listing_type') == 'rent' ? 'selected' : '' }}>
                                    Rent
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                Search
                            </button>
                        </div>

                        <div class="col-md-12">
                            <a href="{{ route('properties.index') }}" class="btn btn-outline-secondary btn-lg w-100">
                                Clear
                            </a>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Properties Section -->
    <div class="container py-5 mt-4">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Featured Properties</h2>
                <p class="text-muted mb-0">Browse the latest real estate listings</p>
            </div>
        </div>

        @if($properties->count() > 0)

            <div class="row g-4">
                @foreach($properties as $property)
                    <div class="col-md-6 col-lg-4">
                        <div class="card property-card shadow-sm h-100 position-relative">

                            @if($property->images->count() > 0)
                                <img src="{{ asset('storage/' . $property->images->first()->image) }}"
                                    class="card-img-top property-img" alt="{{ $property->title }}">
                            @elseif($property->image)
                                <img src="{{ asset('storage/' . $property->image) }}" class="card-img-top property-img"
                                    alt="{{ $property->title }}">
                            @else
                                <img src="https://via.placeholder.com/600x400?text=No+Image" class="card-img-top property-img"
                                    alt="No Image">
                            @endif

                            @php
    if ($property->status === 'sold') {
        $badgeText = 'Sold';
        $badgeClass = 'bg-danger';
    } elseif ($property->status === 'rented') {
        $badgeText = 'Rented';
        $badgeClass = 'bg-secondary';
    } elseif ($property->listing_type === 'sale') {
        $badgeText = 'Sale';
        $badgeClass = 'bg-success';
    } elseif ($property->listing_type === 'rent') {
        $badgeText = 'Rent';
        $badgeClass = 'bg-primary';
    } else {
        $badgeText = ucfirst($property->listing_type);
        $badgeClass = 'bg-dark';
    }
@endphp

<span class="badge {{ $badgeClass }} badge-type">
    {{ $badgeText }}
</span>

                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold">
                                    {{ $property->title }}
                                </h5>

                                <p class="text-muted mb-2">
                                    {{ $property->city }}
                                    @if($property->district)
                                        / {{ $property->district }}
                                    @endif
                                </p>

                                <p class="price mb-3">
                                    {{ number_format($property->price) }} TL
                                </p>

                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <div class="feature-box text-center">
                                            {{ $property->area }} m²
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="feature-box text-center">
                                            {{ $property->rooms }} Rooms
                                        </div>
                                    </div>

                                    <div class="col-4">
                                        <div class="feature-box text-center">
                                            {{ $property->bathrooms }} Baths
                                        </div>
                                    </div>
                                </div>

                                <p class="mb-2">
                                    <strong>Type:</strong> {{ ucfirst($property->property_type) }}
                                </p>

                                <p class="text-muted small">
                                    {{ \Illuminate\Support\Str::limit($property->description, 80) }}
                                </p>

                                <div class="d-grid gap-2 mt-3">
                                    <a href="{{ route('properties.show', $property->id) }}" class="btn btn-outline-primary">
                                        View Details
                                    </a>

                                    @if(auth()->check() && auth()->user()->role === 'admin')
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <a href="{{ route('properties.edit', $property->id) }}"
                                                    class="btn btn-warning w-100">
                                                    Edit
                                                </a>
                                            </div>

                                            <div class="col-6">
                                                <form action="{{ route('properties.destroy', $property->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this property?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger w-100">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        @else

            <div class="text-center py-5">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <h4 class="fw-bold">No Properties Found</h4>
                        <p class="text-muted mb-0">
                            No properties have been added yet.
                        </p>
                    </div>
                </div>
            </div>

        @endif
    </div>
    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold">3bdoEmlak</h5>
            <p class="mb-0 text-white-50">
                © 2026 3bdoEmlak. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
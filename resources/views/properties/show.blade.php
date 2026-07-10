<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $property->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .property-image {
            height: 450px;
            object-fit: cover;
            border-radius: 20px;
        }

        .info-box {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .feature-item {
            background: #f1f4f8;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
        }

        .price {
            color: #0d6efd;
            font-size: 32px;
            font-weight: bold;
        }

        .status-badge {
            padding: 8px 14px;
            font-size: 14px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('properties.index') }}">
                RealEstate
            </a>

            <div class="ms-auto">
                <a href="{{ route('properties.index') }}" class="btn btn-outline-primary">
                    Back to Properties
                </a>
            </div>
        </div>
    </nav>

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

    <div class="container py-5">

        <div class="row g-4">

            <!-- Property Image -->
            <div class="col-lg-7">

                @if($property->images->count() > 0)

                    <div id="propertyImagesCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-4">

                            @foreach($property->images as $index => $image)
                                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $image->image) }}"
                                         class="d-block w-100 property-image"
                                         alt="{{ $property->title }}">
                                </div>
                            @endforeach

                        </div>

                        @if($property->images->count() > 1)
                            <button class="carousel-control-prev" type="button"
                                    data-bs-target="#propertyImagesCarousel"
                                    data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>

                            <button class="carousel-control-next" type="button"
                                    data-bs-target="#propertyImagesCarousel"
                                    data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        @endif
                    </div>

                @elseif($property->image)

                    <img src="{{ asset('storage/' . $property->image) }}"
                         class="img-fluid w-100 property-image"
                         alt="{{ $property->title }}">

                @else

                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center property-image">
                        <h4 class="text-muted">No Image</h4>
                    </div>

                @endif

            </div>

            <!-- Property Info -->
            <div class="col-lg-5">
                <div class="info-box h-100">

                    <span class="badge {{ $badgeClass }} status-badge mb-3">
                        {{ $badgeText }}
                    </span>

                    <h1 class="fw-bold mb-3">
                        {{ $property->title }}
                    </h1>

                    <p class="text-muted mb-2">
                        {{ $property->city }}
                        @if($property->district)
                            / {{ $property->district }}
                        @endif
                    </p>

                    <p class="price mb-4">
                        {{ number_format($property->price) }} TL
                    </p>

                    <p>
                        <strong>Property Type:</strong>
                        {{ ucfirst($property->property_type) }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst($property->status) }}
                    </p>

                    <p>
                        <strong>Address:</strong>
                        {{ $property->address }}
                    </p>

                    <hr>

                    @if($property->status === 'available')
                        <a href="#contactForm" class="btn btn-primary btn-lg w-100">
                            Contact Owner
                        </a>
                    @else
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            {{ ucfirst($property->status) }} - Not Available
                        </button>
                    @endif

                </div>
            </div>

        </div>

        <!-- Features -->
        <div class="row g-3 mt-4">
            <div class="col-md-4">
                <div class="feature-item">
                    <h5 class="fw-bold">{{ $property->area }} m²</h5>
                    <p class="mb-0 text-muted">Area</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-item">
                    <h5 class="fw-bold">{{ $property->rooms }}</h5>
                    <p class="mb-0 text-muted">Rooms</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-item">
                    <h5 class="fw-bold">{{ $property->bathrooms }}</h5>
                    <p class="mb-0 text-muted">Bathrooms</p>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="info-box mt-4">
            <h3 class="fw-bold mb-3">Description</h3>
            <p class="text-muted fs-5">
                {{ $property->description }}
            </p>
        </div>

        <!-- Contact Form -->
        <div class="info-box mt-4" id="contactForm">
            <h3 class="fw-bold mb-3">Contact Owner</h3>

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

            @if($property->status !== 'available')

                <div class="alert alert-warning mb-0">
                    This property is {{ ucfirst($property->status) }}. You cannot contact the owner for this property.
                </div>

            @else

                @auth
                    <div class="alert alert-info">
                        You are sending this message as:
                        <strong>{{ auth()->user()->name }}</strong>
                        —
                        {{ auth()->user()->email }}
                    </div>

                    <form action="{{ route('properties.messages.store', $property->id) }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-12">
                                <label class="form-label">Phone Number</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control form-control-lg"
                                       placeholder="Optional phone number">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Message</label>
                                <textarea name="message"
                                          class="form-control"
                                          rows="5"
                                          required
                                          placeholder="Write your message about this property..."></textarea>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    Send Message
                                </button>
                            </div>

                        </div>
                    </form>
                @else
                    <div class="alert alert-warning">
                        You must login first to contact the property owner.
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('user.login') }}" class="btn btn-primary">
                            Login
                        </a>

                        <a href="{{ route('user.register') }}" class="btn btn-outline-primary">
                            Register
                        </a>
                    </div>
                @endauth

            @endif
        </div>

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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Property</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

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

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">

                        <h2 class="fw-bold mb-4">Edit Property</h2>

                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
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

                        <!-- Main Update Form -->
                        <form action="{{ route('properties.update', $property->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label">Property Title</label>
                                    <input type="text" name="title" class="form-control form-control-lg"
                                        value="{{ old('title', $property->title) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="price" class="form-control form-control-lg"
                                        value="{{ old('price', $property->price) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select form-select-lg" required>
                                        <option value="available" {{ $property->status == 'available' ? 'selected' : '' }}>
                                            Available
                                        </option>
                                        <option value="sold" {{ $property->status == 'sold' ? 'selected' : '' }}>
                                            Sold
                                        </option>
                                        <option value="rented" {{ $property->status == 'rented' ? 'selected' : '' }}>
                                            Rented
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Property Type</label>
                                    <select name="property_type" class="form-select form-select-lg" required>
                                        <option value="apartment" {{ $property->property_type == 'apartment' ? 'selected' : '' }}>
                                            Apartment
                                        </option>
                                        <option value="villa" {{ $property->property_type == 'villa' ? 'selected' : '' }}>
                                            Villa
                                        </option>
                                        <option value="land" {{ $property->property_type == 'land' ? 'selected' : '' }}>
                                            Land
                                        </option>
                                        <option value="shop" {{ $property->property_type == 'shop' ? 'selected' : '' }}>
                                            Shop
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Listing Type</label>
                                    <select name="listing_type" class="form-select form-select-lg" required>
                                        <option value="sale" {{ $property->listing_type == 'sale' ? 'selected' : '' }}>
                                            Sale
                                        </option>
                                        <option value="rent" {{ $property->listing_type == 'rent' ? 'selected' : '' }}>
                                            Rent
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control form-control-lg"
                                        value="{{ old('city', $property->city) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">District</label>
                                    <input type="text" name="district" class="form-control form-control-lg"
                                        value="{{ old('district', $property->district) }}">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control form-control-lg"
                                        value="{{ old('address', $property->address) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Area m²</label>
                                    <input type="number" name="area" class="form-control form-control-lg"
                                        value="{{ old('area', $property->area) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Rooms</label>
                                    <input type="number" name="rooms" class="form-control form-control-lg"
                                        value="{{ old('rooms', $property->rooms) }}">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Bathrooms</label>
                                    <input type="number" name="bathrooms" class="form-control form-control-lg"
                                        value="{{ old('bathrooms', $property->bathrooms) }}">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Current Images</label>

                                    <div class="row g-3 mb-3">
                                        @forelse($property->images as $image)
                                            <div class="col-md-3">
                                                <div class="card border-0 shadow-sm">
                                                    <img src="{{ asset('storage/' . $image->image) }}"
                                                        class="card-img-top rounded-top"
                                                        style="height: 120px; width: 100%; object-fit: cover;"
                                                        alt="Property Image">

                                                    <div class="card-body p-2">
                                                        <button type="submit"
                                                                form="delete-image-{{ $image->id }}"
                                                                class="btn btn-danger btn-sm w-100"
                                                                onclick="return confirm('Are you sure you want to delete this image?');">
                                                            Delete Image
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-12">
                                                <div class="alert alert-info">
                                                    No images uploaded for this property.
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Add New Images</label>
                                    <input type="file" name="images[]" class="form-control form-control-lg" multiple>
                                    <small class="text-muted">New images will be added to the old images.</small>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="5">{{ old('description', $property->description) }}</textarea>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Update Property
                                    </button>
                                </div>

                            </div>
                        </form>

                        <!-- Image Delete Forms: خارج فورم التعديل الرئيسي -->
                        @foreach($property->images as $image)
                            <form id="delete-image-{{ $image->id }}"
                                  action="{{ route('property.images.destroy', $image->id) }}"
                                  method="POST"
                                  style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endforeach

                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
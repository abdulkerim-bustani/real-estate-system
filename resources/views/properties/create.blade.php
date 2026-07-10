<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Property</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('properties.index') }}">
                3bdoEmlak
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

                        <h2 class="fw-bold mb-4">Add New Property</h2>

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

                        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">

                                <div class="col-md-12">
                                    <label class="form-label">Property Title</label>
                                    <input type="text" name="title" class="form-control form-control-lg"
                                        placeholder="Example: Modern Apartment in Istanbul" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="price" class="form-control form-control-lg"
                                        placeholder="Example: 3500000" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select form-select-lg" required>
                                        <option value="available">Available</option>
                                        <option value="sold">Sold</option>
                                        <option value="rented">Rented</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Property Type</label>
                                    <select name="property_type" class="form-select form-select-lg" required>
                                        <option value="">Select Type</option>
                                        <option value="apartment">Apartment</option>
                                        <option value="villa">Villa</option>
                                        <option value="land">Land</option>
                                        <option value="shop">Shop</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Listing Type</label>
                                    <select name="listing_type" class="form-select form-select-lg" required>
                                        <option value="">Select Listing Type</option>
                                        <option value="sale">Sale</option>
                                        <option value="rent">Rent</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">City</label>
                                    <input type="text" name="city" class="form-control form-control-lg"
                                        placeholder="Example: Istanbul" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">District</label>
                                    <input type="text" name="district" class="form-control form-control-lg"
                                        placeholder="Example: Esenyurt">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control form-control-lg"
                                        placeholder="Full address">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Area m²</label>
                                    <input type="number" name="area" class="form-control form-control-lg"
                                        placeholder="120">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Rooms</label>
                                    <input type="number" name="rooms" class="form-control form-control-lg"
                                        placeholder="3">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Bathrooms</label>
                                    <input type="number" name="bathrooms" class="form-control form-control-lg"
                                        placeholder="2">
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Property Images</label>
                                    <input type="file" name="images[]" class="form-control form-control-lg" multiple>
                                    <small class="text-muted">You can select more than one image.</small>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="5"
                                        placeholder="Write property description..."></textarea>
                                </div>

                                <div class="col-md-12 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        Save Property
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
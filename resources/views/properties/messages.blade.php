<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Property Messages</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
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
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Property Messages</h2>
                <p class="text-muted mb-0">Messages sent by users about properties</p>
            </div>
        </div>

        @if($messages->count() > 0)

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Property</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($messages as $message)
                                    <tr>
                                        <td>{{ $message->id }}</td>

                                        <td>
                                            @if($message->property)
                                                <a href="{{ route('properties.show', $message->property->id) }}"
                                                    class="text-decoration-none fw-bold">
                                                    {{ $message->property->title }}
                                                </a>
                                            @else
                                                <span class="text-muted">Property deleted</span>
                                            @endif
                                        </td>

                                        <td>{{ $message->name }}</td>

                                        <td>{{ $message->email }}</td>

                                        <td>
                                            {{ $message->phone ?? 'No phone' }}
                                        </td>

                                        <td style="max-width: 300px;">
                                            {{ $message->message }}
                                        </td>

                                        <td>
                                            {{ $message->created_at->format('Y-m-d H:i') }}
                                        </td>
                                        <td>
                                            <form action="{{ route('messages.destroy', $message->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        @else

            <div class="alert alert-info text-center">
                No messages have been received yet.
            </div>

        @endif

    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <h5 class="fw-bold">3bdoEmlak</h5>
            <p class="mb-0 text-white-50">
                © 2026 3bdoEmlak. All rights reserved.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
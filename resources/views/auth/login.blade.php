<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5">

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5">

                <h2 class="fw-bold text-center mb-2">User Login</h2>
                <p class="text-muted text-center mb-4">
                    Login to your RealEstate account
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        Invalid email or password.
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('user.login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control form-control-lg" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Login
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted">Don't have an account?</span>
                    <a href="{{ route('user.register') }}" class="text-decoration-none">
                        Register
                    </a>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('properties.index') }}" class="text-decoration-none">
                        Back to Website
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

</body>
</html>
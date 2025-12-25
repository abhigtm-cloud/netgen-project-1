<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="text-center p-5 bg-white border rounded shadow-sm" style="width: 100%; max-width: 400px;">
            
            <h2 class="fw-bold mb-4">ADMIN PANEL</h2>
            
            <hr class="mb-4">

            <div class="d-grid gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary">Register</a>
                @endauth
            </div>

        </div>
    </div>

</body>
</html>
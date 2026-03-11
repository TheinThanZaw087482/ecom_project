<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Auth')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f1d2e;
            --accent: #1f8a70;
            --sand: #f5f1e8;
        }
        body {
            font-family: 'Manrope', sans-serif;
            background: linear-gradient(135deg, #f5f1e8, #e2f3f0);
            color: var(--ink);
        }
        .auth-card {
            border: 0;
            box-shadow: 0 20px 45px rgba(15, 29, 46, 0.12);
        }
        .brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
        }
        .btn-accent:hover {
            background: #176f59;
            border-color: #176f59;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="text-center mb-4">
                    <div class="brand h3 mb-1">Ecom Admin</div>
                    <div class="text-muted">Secure dashboard access</div>
                </div>
                <div class="card auth-card p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Data Perpustakaan')</title>

    {{-- Bootstrap --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.css') }}">

    <style>
        body {
            font-family: 'Poppins', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .navbar-brand {
            letter-spacing: .5px;
        }
        .page-title {
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-light">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #04151f;">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="#">
                📚 Data Perpustakaan
            </a>
        </div>
    </nav>

    {{-- CONTENT --}}
    <div class="container mt-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                {{-- JUDUL HALAMAN --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="page-title mb-0">@yield('page-title')</h4>
                    @yield('page-action')
                </div>

                <hr class="mt-0">

                {{-- ISI --}}
                @yield('content')

            </div>
        </div>
    </div>

    {{-- FOOTER --}}
    <footer class="text-center text-muted mt-5 mb-3 small">
        © 2026 Data Perpustakaan • survive by coffee ☕
    </footer>

</body>
</html>
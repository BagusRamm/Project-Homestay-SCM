    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Homestay')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Homestay SCM</a>
            <div class="ms-auto d-flex gap-2 align-items-center">
                @auth
                    <span class="text-white">{{ auth()->user()->name }}</span>
                    <form action="{{ url('/logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ url('/register') }}" class="btn btn-light btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
           @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @if (session('success'))
   <div class="toast-container position-fixed top-0 end-0 p-3 mt-5">
        <div id="toastSuccess" class="toast text-bg-success border-0" role="alert" data-bs-delay="3000">
            <div class="d-flex">
                <div class="toast-body">{{ session('success') }}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <script>
        new bootstrap.Toast(document.getElementById('toastSuccess')).show();
    </script>
    @endif
    </body>
    </html>

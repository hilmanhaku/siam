<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SIAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">SIAM - Administrasi Mahasiswa</a>
            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-white">{{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @auth
                <aside class="col-md-2 bg-white min-vh-100 p-3">
                    <h5>Menu Utama</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mahasiswa.index') }}" class="nav-link">Data Mahasiswa</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('mahasiswa.create') }}" class="nav-link">Tambah Mahasiswa</a>
                        </li>
                    </ul>
                </aside>
            @endauth

            <main class="{{ Auth::check() ? 'col-md-10' : 'col-12' }} p-4">
                @yield('content')
            </main>
        </div>
    </div>

    <footer class="text-center bg-white p-3">
        <small>SIAM - Sistem Informasi Administrasi Mahasiswa</small>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>

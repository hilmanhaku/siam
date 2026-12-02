BLADE/HTML – resources/views/layouts/app.blade.php
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,
initial-scale=1">
<title>@yield('title') - SIAM</title>
<!-- Bootstrap CSS -->
<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/
bootstrap.min.css"
rel="stylesheet">
<!-- CSS buatan sendiri -->
<link rel="stylesheet" href="{{ asset('css/app.css')
}}">
</head>
<body>
<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
<div class="container-fluid">
<a class="navbar-brand" href="/">SIAM -
Administrasi Mahasiswa</a>
</div>
</nav>
<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<aside class="col-md-2 bg-white min-vh-100 p-3">
<h5>Menu Utama</h5>
<ul class="nav flex-column">
<li class="nav-item">

<a href="/" class="nav-
link">Dashboard</a>

</li>
<li class="nav-item">

<a href="/mahasiswa" class="nav-
link">Data Mahasiswa</a>

</li>
<li class="nav-item">
<a href="/mahasiswa/tambah"
class="nav-link">Tambah Mahasiswa</a>
</li>
</ul>
</aside>
<!-- Konten halaman -->
<main class="col-md-10 p-4">
@yield('content')
</main>
</div>
</div>
<!-- Footer -->
<footer class="text-center bg-white p-3">
<small>SIAM - Sistem Informasi Administrasi
Mahasiswa</small>
</footer>
<!-- jQuery harus sebelum app.js -->

<script src="https://code.jquery.com/jquery-
3.7.1.min.js"></script>

<!-- Bootstrap JavaScript -->
<script
src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bo
otstrap.bundle.min.js"></script>
<!-- JavaScript SIAM -->
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Dashboard Pelanggan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">


</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand">⚡ Listrik Pascabayar</span>


<form method="POST" action="{{ route('pelanggan.logout') }}">
    @csrf
    <button class="btn btn-sm btn-light">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>


</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>

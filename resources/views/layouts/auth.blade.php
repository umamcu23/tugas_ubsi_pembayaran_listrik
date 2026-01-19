<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Login')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body class="@yield('body-class', 'bg-light')">

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="width: 380px;">
        <div class="card-body p-4">

        <h4 class="text-center mb-3">
            @yield('heading')
        </h4>

        @yield('content')

        <div class="text-center mt-3 text-muted small">
            @yield('footer-text')
        </div>

    </div>
</div>

</div>

{{-- SWEETALERT ERROR --}}
@if (session('error'))

<script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: "{{ session('error') }}",
        confirmButtonColor: '#d33'
    })
</script>

@endif

{{-- GLOBAL SCRIPT --}}

<script>
    function togglePassword(id, icon) {
        const input = document.getElementById(id);
        const i = document.getElementById(icon);

        if (input.type === "password") {
            input.type = "text";
            i.classList.remove('bi-eye');
            i.classList.add('bi-eye-slash');
        } else {
            input.type = "password";
            i.classList.remove('bi-eye-slash');
            i.classList.add('bi-eye');
        }
    }
</script>

</body>
</html>

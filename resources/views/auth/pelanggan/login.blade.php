@extends('layouts.auth')

@section('title', 'Login Pelanggan')
@section('heading', 'Login Pelanggan')
@section('footer-text', 'Akses Pelanggan Listrik Pascabayar')
@section('body-class', 'bg-primary bg-gradient')

@section('content')

<form method="POST" action="{{ route('pelanggan.login') }}">
    @csrf

<div class="mb-3">
    <label class="form-label">Username</label>
    <input type="text"
           name="username"
           class="form-control"
           required autofocus>
</div>

<div class="mb-3">
    <label class="form-label">Password</label>
    <div class="input-group">
        <input type="password"
               name="password"
               id="pelangganPassword"
               class="form-control"
               required>
        <span class="input-group-text"
              style="cursor:pointer"
              onclick="togglePassword('pelangganPassword','pelangganEye')">
            <i id="pelangganEye" class="bi bi-eye"></i>
        </span>
    </div>
</div>

<button class="btn btn-success w-100">
    Login
</button>

</form>
@endsection

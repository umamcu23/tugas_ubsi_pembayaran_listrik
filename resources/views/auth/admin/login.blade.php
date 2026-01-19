@extends('layouts.auth')

@section('title', 'Login Admin')
@section('heading', 'Login Admin')
@section('footer-text', 'Admin Panel Pembayaran Listrik')

@section('content')

<form method="POST" action="{{ route('admin.login') }}">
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
               id="adminPassword"
               class="form-control"
               required>
        <span class="input-group-text"
              style="cursor:pointer"
              onclick="togglePassword('adminPassword','adminEye')">
            <i id="adminEye" class="bi bi-eye"></i>
        </span>
    </div>
</div>

<button class="btn btn-primary w-100">
    Login
</button>

</form>
@endsection

@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

<div class="row g-4">


<div class="col-md-3">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-people fs-2 text-primary"></i>
            <h6 class="mt-2">Total Pelanggan</h6>
            <h4>120</h4>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-receipt fs-2 text-success"></i>
            <h6 class="mt-2">Tagihan Aktif</h6>
            <h4>85</h4>
        </div>
    </div>
</div>

<div class="col-md-3">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-lightning fs-2 text-warning"></i>
            <h6 class="mt-2">Tarif Tersedia</h6>
            <h4>3</h4>
        </div>
    </div>
</div>


</div>
@endsection
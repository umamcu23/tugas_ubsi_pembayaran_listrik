@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')
<div class="row mb-4">
<div class="col-md-3 mb-3">
    <div class="kpi-card bg-white text-dark">
        <div class="d-flex align-items-center">
            <i class="bi bi-people-fill fs-2 me-3 text-primary"></i>
            <div>
                <h6>Pelanggan</h6>
                <h4>{{ $totalPelanggan ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <div class="kpi-card bg-white text-dark">
        <div class="d-flex align-items-center">
            <i class="bi bi-lightning-fill fs-2 me-3 text-warning"></i>
            <div>
                <h6>Tarif</h6>
                <h4>{{ $totalTarif ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <div class="kpi-card bg-white text-dark">
        <div class="d-flex align-items-center">
            <i class="bi bi-receipt fs-2 me-3 text-success"></i>
            <div>
                <h6>Tagihan</h6>
                <h4>{{ $totalTagihan ?? 0 }}</h4>
            </div>
        </div>
    </div>
</div>
<div class="col-md-3 mb-3">
    <div class="kpi-card bg-white text-dark">
        <div class="d-flex align-items-center">
            <i class="bi bi-cash-stack fs-2 me-3 text-danger"></i>
            <div>
                <h6>Pendapatan</h6>
                <h4>Rp {{ number_format($totalPendapatan ?? 0,0,',','.') }}</h4>
            </div>
        </div>
    </div>
</div>
</div>

@endsection
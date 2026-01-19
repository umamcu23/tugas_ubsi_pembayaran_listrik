@extends('layouts.admin')

@section('title','Dashboard Admin')

@section('content')

{{-- <div class="row g-4">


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


</div> --}}
 <!-- KPI SECTION -->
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
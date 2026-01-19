@extends('layouts.pelanggan')

@section('title','Dashboard Pelanggan')

@section('content')

<div class="row g-4">

```
<div class="col-md-4">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-person fs-2 text-primary"></i>
            <h6 class="mt-2">Nama Pelanggan</h6>
            <strong>{{ auth()->guard('pelanggan')->user()->nama_pelanggan }}</strong>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-receipt fs-2 text-warning"></i>
            <h6 class="mt-2">Tagihan Bulan Ini</h6>
            <h4>Rp 350.000</h4>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <i class="bi bi-lightning fs-2 text-success"></i>
            <h6 class="mt-2">Daya</h6>
            <h4>1300 VA</h4>
        </div>
    </div>
</div>
```

</div>
@endsection

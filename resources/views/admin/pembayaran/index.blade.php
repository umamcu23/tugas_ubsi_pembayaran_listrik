@extends('layouts.admin')

@section('title','Data Pembayaran')

@section('content')
<div class="card shadow border-0">

    {{-- HEADER --}}
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-white text-primary mb-1">
                <i class="bi bi-cash-stack me-1"></i>
                Transaksi Riwayat Pembayaran
            </span>

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-receipt-cutoff me-1"></i>
                Data Pembayaran
            </h5>

            <small class="text-white-50">
                Riwayat pembayaran tagihan listrik pelanggan
            </small>
        </div>
    </div>

    {{-- BODY --}}
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle w-100" id="tabel">
                <thead class="table-light text-center align-middle">
                    <tr>
                        <th width="5%">No</th>

                        <th>
                            <i class="bi bi-person-badge me-1"></i>
                            Pelanggan
                        </th>

                        <th>
                            <i class="bi bi-calendar-event me-1"></i>
                            Tanggal Bayar
                        </th>

                        <th>
                            <i class="bi bi-calendar-month me-1"></i>
                            Bulan Bayar
                        </th>

                        <th class="text-end">
                            <i class="bi bi-cash me-1"></i>
                            Total Bayar
                        </th>

                        <th>
                            <i class="bi bi-person-check me-1"></i>
                            Petugas
                        </th>

                        <th width="12%">
                            <i class="bi bi-gear me-1"></i>
                            Aksi
                        </th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
let tabel = $('#tabel').DataTable({
    processing: true,
    serverSide: true,
    ajax: "{{ route('admin.pembayaran.data') }}",
    columns: [
        { data: 'DT_RowIndex', orderable:false, searchable:false },
        { data: 'pelanggan.nama_pelanggan' },
        { data: 'tanggal_pembayaran' },
        { data: 'bulan_nama' },
        { data: 'total_bayar', className:'text-end' },
        { data: 'user.nama_admin' },
        { data: 'aksi', orderable:false, searchable:false }
    ]
});

function cetakStruk(id) {
    window.open(
        "{{ url('admin/pembayaran/cetak') }}/" + id,
        '_blank'
    );
}
</script>

@endpush

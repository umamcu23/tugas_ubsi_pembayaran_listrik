@extends('layouts.admin')

@section('title','Data Penggunaan Listrik')

@section('content')
<div class="card shadow-lg border-0">

    {{-- HEADER --}}
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-white text-primary shadow-sm mb-1">
                <i class="bi bi-speedometer me-1"></i>
                Transaksi Penggunaan
            </span>

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-lightning-charge-fill me-2"></i>
                Data Penggunaan Listrik
            </h5>

            <small class="text-white-50">
                Input dan monitoring meter listrik pelanggan per bulan
            </small>
        </div>

        <button class="btn btn-light btn-sm d-flex align-items-center gap-1 shadow-sm"
                onclick="tambah()">
            <i class="bi bi-plus-circle text-primary"></i>
            <span class="text-primary fw-semibold d-none d-md-inline">
                Tambah Penggunaan
            </span>
        </button>
    </div>

    {{-- BODY --}}
    <div class="card-body">

    <!-- Info helper -->
    <div class="alert alert-info d-flex align-items-center mb-3 small">
        <i class="bi bi-info-circle me-2 fs-5"></i>
        <div>
            Data <strong>Penggunaan Listrik</strong> pelanggan per bulan.
            <br>
            <span class="text-muted">
                Pemakaian dihitung dari <em>Meter Akhir − Meter Awal</em>.
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle w-100" id="tabel">

            <thead class="text-center align-middle">
                <tr>
                    <th width="5%">No</th>
                    <th>
                        <i class="bi bi-person-circle me-1"></i>
                        Pelanggan
                    </th>
                    <th>
                        <i class="bi bi-lightning-charge me-1"></i>
                        No KWH
                    </th>
                    <th>
                        <i class="bi bi-calendar-month me-1"></i>
                        Bulan
                    </th>
                    <th>
                        <i class="bi bi-calendar-event me-1"></i>
                        Tahun
                    </th>
                    <th>
                        <i class="bi bi-speedometer me-1"></i>
                        Meter Awal
                    </th>
                    <th>
                        <i class="bi bi-speedometer2 me-1"></i>
                        Meter Akhir
                    </th>
                    <th>
                        <i class="bi bi-activity me-1"></i>
                        Pemakaian<br>
                        <small class="text-muted">(KWH)</small>
                    </th>
                    <th width="15%">
                        <i class="bi bi-gear me-1"></i>
                        Aksi
                    </th>
                </tr>
            </thead>

            <tbody class="text-center"></tbody>

        </table>
    </div>
</div>


</div>

{{-- MODAL --}}
<div class="modal fade" id="modal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">

      <!-- HEADER -->
      <div class="modal-header bg-primary text-white">
        <div>
            <h5 class="modal-title fw-semibold">
                <i class="bi bi-lightning-charge me-1"></i> Input Penggunaan Listrik
            </h5>
            <small class="text-white-50">
                Digunakan untuk menghitung tagihan listrik bulanan pelanggan
            </small>
        </div>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body">
        <input type="hidden" id="id_penggunaan">

        <!-- INFO -->
        <div class="alert alert-info small mb-4">
            <i class="bi bi-info-circle me-1"></i>
            Pastikan meter akhir lebih besar dari meter awal agar perhitungan KWH akurat.
        </div>

        <div class="row g-3">

            <!-- PELANGGAN -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Pelanggan
                </label>
                <select id="id_pelanggan" class="form-select">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id_pelanggan }}">
                            {{ $p->nama_pelanggan }} • No. KWH {{ $p->nomor_kwh }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Pilih pelanggan berdasarkan nama atau nomor KWH
                </small>
            </div>

            <!-- BULAN -->
            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Bulan Tagihan
                </label>
                <select id="bulan" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}">
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
                <small class="text-muted">
                    Periode penggunaan listrik
                </small>
            </div>

            <!-- TAHUN -->
            <div class="col-md-3">
                <label class="form-label fw-semibold">
                    Tahun
                </label>
                <input type="number" id="tahun" class="form-control" value="{{ date('Y') }}">
                <small class="text-muted">
                    Tahun tagihan
                </small>
            </div>

            <!-- METER AWAL -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Meter Awal (KWH)
                </label>
                <input type="number" id="meter_awal" class="form-control" placeholder="Contoh: 1200">
                <small class="text-muted">
                    Angka meter bulan sebelumnya
                </small>
            </div>

            <!-- METER AKHIR -->
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Meter Akhir (KWH)
                </label>
                <input type="number" id="meter_akhir" class="form-control" placeholder="Contoh: 1350">
                <small class="text-muted">
                    Angka meter bulan berjalan
                </small>
            </div>

        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer bg-light">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i> Batal
        </button>
        <button class="btn btn-primary" onclick="simpan()">
            <i class="bi bi-save me-1"></i> Simpan Data
        </button>
      </div>

    </div>
  </div>
</div>

@endsection
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@push('scripts')
<script>
let modal = new bootstrap.Modal(document.getElementById('modal'));

let tabel = $('#tabel').DataTable({
    processing: true,
    serverSide: true,
    responsive: true,
    ajax: "{{ route('admin.penggunaan.data') }}",
    columns: [
        { data: 'DT_RowIndex', orderable:false, searchable:false },
        { data: 'pelanggan.nama_pelanggan' },
        { data: 'pelanggan.nomor_kwh' },
        { data: 'bulan' },
        { data: 'tahun' },
        { data: 'meter_awal' },
        { data: 'meter_akhir' },
        { data: 'pemakaian' },
        { data: 'aksi', orderable:false, searchable:false }
    ]
});

function tambah(){
    $('#id_penggunaan').val('');
    $('#id_pelanggan').val('');
    $('#meter_awal').val('');
    $('#meter_akhir').val('');
    modal.show();
}
function simpan(){
    $.ajax({
        url: "{{ route('admin.penggunaan.store') }}",
        type: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            id_pelanggan: $('#id_pelanggan').val(),
            bulan: $('#bulan').val(),
            tahun: $('#tahun').val(),
            meter_awal: $('#meter_awal').val(),
            meter_akhir: $('#meter_akhir').val(),
        },
        success: res => {
            Swal.fire('Sukses', res.message, 'success');
            modal.hide();
            tabel.ajax.reload(null, false);
        },
        error: err => {
            let message = err.responseJSON?.message ?? 'Terjadi kesalahan';
            Swal.fire('Peringatan', message, 'warning');
        }
    });
}

function hapus(id){
    Swal.fire({
        title: 'Hapus Tagihan?',
        text: 'Data tidak dapat dikembalikan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus'
    }).then(result => {
        if(result.isConfirmed){
            $.ajax({
                url: "{{ url('admin/tagihan') }}/" + id,
                type: 'DELETE',
                data: {_token: "{{ csrf_token() }}"},
                success: res => {
                    Swal.fire('Sukses', res.message, 'success');
                    tabel.ajax.reload();
                }
            });
        }
    });
}
</script>
@endpush

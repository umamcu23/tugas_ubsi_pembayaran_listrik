@extends('layouts.admin')

@section('title','Data Pelanggan')

@section('content') 

<div class="card shadow-lg border-0">
    <!-- Header -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-white text-primary shadow-sm mb-1">
                <i class="bi bi-database-fill me-1"></i>
                Master Data Pelanggan
            </span>

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-people-fill me-2"></i>
                Data Pelanggan
            </h5>
            <small class="text-white-50">
                Daftar pelanggan terdaftar beserta informasi tarif dan KWH
            </small>
        </div>

        <!-- KONTRAS TEPAT -->
        <button class="btn btn-light btn-sm d-flex align-items-center gap-1 shadow-sm"
                onclick="tambah()"
                title="Tambah data pelanggan">
            <i class="bi bi-plus-circle text-primary"></i>
            <span class="text-primary fw-semibold d-none d-md-inline">Tambah Pelanggan</span>
        </button>
    </div>

    <!-- Body -->
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle w-100" id="tabel">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>
                            <i class="bi bi-person-circle me-1"></i>
                            Username
                        </th>
                        <th>
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                            No KWH
                        </th>
                        <th>
                            <i class="bi bi-card-text me-1"></i>
                            Nama Pelanggan
                        </th>
                        <th>
                            <i class="bi bi-cash-coin text-success me-1"></i>
                            Tarif
                        </th>
                        <th width="15%" class="text-center">
                            <i class="bi bi-gear-fill me-1"></i>
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <!-- DataTables -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="card-footer text-muted small text-end">
        <i class="bi bi-clock-history me-1"></i>
        Data diperbarui secara realtime
    </div>
</div>

<!-- MODAL DATA PELANGGAN -->
<div class="modal fade" id="modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg">

      <!-- Header -->
      <div class="modal-header bg-primary text-white">
        <div>
            <!-- INFO LABEL -->
            <span class="badge bg-white text-primary shadow-sm mb-1">
                <i class="bi bi-database-fill me-1"></i>
                Master Pelanggan
            </span>

            <h5 class="modal-title mb-0 fw-semibold">
                <i class="bi bi-people-fill me-2"></i>
                Form Data Pelanggan
            </h5>
            <small class="text-white-50">
                Tambah atau ubah data pelanggan
            </small>
        </div>

        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>

      <!-- Body -->
      <div class="modal-body">
        <input type="hidden" id="id">

        <div class="row g-3">

          <!-- Username -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">
                <i class="bi bi-person-circle me-1"></i>
                Username
            </label>
            <input type="text" class="form-control" id="username">
            <small class="text-muted">
                Digunakan sebagai akun login pelanggan
            </small>
          </div>

          <!-- Password -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">
                <i class="bi bi-key-fill me-1"></i>
                Password
                <span id="infoPassword" class="text-muted fw-normal">
                    (kosongkan jika tidak diubah)
                </span>
            </label>
            <input type="password" class="form-control" id="password">
          </div>

          <!-- Nomor KWH -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                Nomor KWH
            </label>
            <input type="text" class="form-control" id="nomor_kwh">
            <small class="text-muted">
                Nomor meter listrik pelanggan
            </small>
          </div>

          <!-- Nama Pelanggan -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">
                <i class="bi bi-card-text me-1"></i>
                Nama Pelanggan
            </label>
            <input type="text" class="form-control" id="nama_pelanggan">
          </div>

          <!-- Alamat -->
          <div class="col-12">
            <label class="form-label fw-semibold">
                <i class="bi bi-geo-alt-fill me-1"></i>
                Alamat Lengkap
            </label>
            <textarea class="form-control" id="alamat" rows="2"></textarea>
          </div>

          <!-- Tarif -->
          <div class="col-md-12">
            <label class="form-label fw-semibold">
                <i class="bi bi-cash-coin text-success me-1"></i>
                Tarif Listrik
            </label>
            <select id="id_tarif" class="form-select">
                <option value="">-- Pilih Tarif --</option>
                @foreach($tarif as $t)
                    <option value="{{ $t->id_tarif }}">
                        {{ $t->daya }}
                    </option>
                @endforeach
            </select>
          </div>

        </div>
      </div>

      <!-- Footer -->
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
    autoWidth: false,
    ajax: "{{ route('admin.pelanggan.data') }}",
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'username', name: 'username' },
        { data: 'nomor_kwh', name: 'nomor_kwh' },
        { data: 'nama_pelanggan', name: 'nama_pelanggan' },
        { data: 'tarif.daya', name: 'tarif.daya' },
        { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
    ]
});

function tambah(){
    $('#id').val('');
    $('#username').val('');
    $('#password').val('');
    $('#nomor_kwh').val('');
    $('#nama_pelanggan').val('');
    $('#alamat').val('');
    $('#id_tarif').val('');

    // 🔥 HILANGKAN INFO PASSWORD
    $('#infoPassword').hide();

    modal.show();
}


function hapus(id){
    Swal.fire({
        title: 'Hapus?',
        text: 'Data tidak bisa dikembalikan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then(result => {
        if(result.isConfirmed){
            $.ajax({
                url: '/admin/pelanggan/' + id,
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

<script>
function edit(id){
    $.get('/admin/pelanggan/' + id, res => {
        $('#id').val(res.id_pelanggan);
        $('#username').val(res.username);
        $('#password').val('');
        $('#nomor_kwh').val(res.nomor_kwh);
        $('#nama_pelanggan').val(res.nama_pelanggan);
        $('#alamat').val(res.alamat);
        $('#id_tarif').val(res.id_tarif);

        // 🔥 TAMPILKAN INFO PASSWORD
        $('#infoPassword').show();

        modal.show();
    });
}

</script>

<script>
function simpan(){
    let id = $('#id').val();

    let url = id
        ? "{{ url('admin/pelanggan/update') }}/" + id
        : "{{ route('admin.pelanggan.store') }}";

    let data = {
        _token: "{{ csrf_token() }}",
        username: $('#username').val(),
        password: $('#password').val(),
        nomor_kwh: $('#nomor_kwh').val(),
        nama_pelanggan: $('#nama_pelanggan').val(),
        alamat: $('#alamat').val(),
        id_tarif: $('#id_tarif').val(),
    };

    // 🔥 METHOD SPOOFING
    if(id){
        data._method = 'PUT';
    }

    $.ajax({
        url: url,
        type: 'POST', // tetap POST
        data: data,
        success: res => {
            Swal.fire('Sukses', res.message, 'success');
            modal.hide();

            // 🔄 REFRESH DATA
            tabel.ajax.reload(null, false);
        },
        error: err => {
            Swal.fire(
                'Error',
                err.responseJSON?.message ?? 'Terjadi kesalahan',
                'error'
            );
        }
    });
}

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el)
    })
})
</script>
@endpush

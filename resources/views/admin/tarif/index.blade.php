@extends('layouts.admin')

@section('title','Data Tarif')

@section('content')
<div class="card shadow-lg border-0">
    <!-- Header -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-white text-primary shadow-sm mb-1">
                <i class="bi bi-database-fill me-1"></i>
                Master Data Tarif
            </span>

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-cash-coin me-2"></i>
                Data Tarif Listrik
            </h5>

            <small class="text-white-50">
                Mengelola tarif listrik berdasarkan daya (VA) dan harga per KWH
            </small>
        </div>

        <button class="btn btn-light btn-sm d-flex align-items-center gap-1 shadow-sm"
                onclick="tambah()"
                title="Tambah tarif listrik baru">
            <i class="bi bi-plus-circle text-primary"></i>
            <span class="text-primary fw-semibold d-none d-md-inline">
                Tambah Tarif
            </span>
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle w-100" id="tabel">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>
                            <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                            Daya (VA)
                        </th>
                        <th>
                            <i class="bi bi-cash-stack text-success me-1"></i>
                            Tarif per KWH
                        </th>
                        <th width="15%">
                            <i class="bi bi-gear-fill me-1"></i>
                            Aksi
                        </th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="modal" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content border-0 shadow">

      <!-- Header -->
      <div class="modal-header bg-primary text-white">
        <div>
            <h5 class="modal-title mb-0 fw-semibold">
                <i class="bi bi-cash-coin me-1"></i>
                Form Tarif Listrik
            </h5>
            <small class="text-white-50">
                Isi data tarif sesuai daya listrik pelanggan
            </small>
        </div>

        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- Body -->
      <div class="modal-body">
        <input type="hidden" id="id_tarif">

        <div class="mb-3">
            <label class="form-label fw-semibold">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                Daya Listrik (VA)
            </label>
            <input type="text" id="daya" class="form-control"
                   placeholder="Contoh: 450 VA, 900 VA, 1300 VA">
            <small class="text-muted">
                Daya listrik yang digunakan pelanggan
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">
                <i class="bi bi-cash-stack text-success me-1"></i>
                Tarif per KWH
            </label>
            <input type="number" step="0.01" id="tarifperkwh" class="form-control"
                   placeholder="Contoh: 1444.70">
            <small class="text-muted">
                Harga listrik per KWH dalam Rupiah
            </small>
        </div>
      </div>

      <!-- Footer -->
      <div class="modal-footer bg-light">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1"></i>
            Batal
        </button>
        <button class="btn btn-primary" onclick="simpan()">
            <i class="bi bi-save me-1"></i>
            Simpan Data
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
    ajax: "{{ route('admin.tarif.data') }}",
    columns: [
        { data: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'daya' },
        { data: 'tarifperkwh' },
        { data: 'aksi', orderable: false, searchable: false }
    ]
});

function tambah(){
    $('#id_tarif').val('');
    $('#daya').val('');
    $('#tarifperkwh').val('');
    modal.show();
}

function edit(id){
    $.get("{{ url('admin/tarif') }}/" + id, res => {
        $('#id_tarif').val(res.id_tarif);
        $('#daya').val(res.daya);
        $('#tarifperkwh').val(res.tarifperkwh);
        modal.show();
    });
}

function simpan(){
    let id = $('#id_tarif').val();

    let url = id
        ? "{{ url('admin/tarif/update') }}/" + id
        : "{{ route('admin.tarif.store') }}";

    let data = {
        _token: "{{ csrf_token() }}",
        daya: $('#daya').val(),
        tarifperkwh: $('#tarifperkwh').val(),
    };

    if(id){
        data._method = 'PUT';
    }

    $.ajax({
        url: url,
        type: 'POST', // tetap POST (method spoofing)
        data: data,
        success: res => {
            Swal.fire('Sukses', res.message, 'success');
            modal.hide();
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

function hapus(id){
    Swal.fire({
        title: 'Hapus tarif?',
        text: 'Data tidak dapat dikembalikan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya'
    }).then(result => {
        if(result.isConfirmed){
            $.ajax({
                url: "{{ url('admin/tarif') }}/" + id,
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
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el)
    })
})
</script>
@endpush

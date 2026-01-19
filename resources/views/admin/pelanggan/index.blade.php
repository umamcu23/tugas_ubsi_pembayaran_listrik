@extends('layouts.admin')

@section('title','Data Pelanggan')

@section('content') <button class="btn btn-primary mb-3" onclick="tambah()">Tambah Pelanggan</button>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Data Pelanggan</h5>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle w-100" id="tabel">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Username</th>
                        <th>No KWH</th>
                        <th>Nama</th>
                        <th>Tarif</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>


<!-- MODAL -->
<div class="modal fade" id="modal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
            <i class="bi bi-people"></i> Form Data Pelanggan
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="id">

        <div class="row g-3">

          <!-- Username -->
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" id="username">
            <small class="text-muted">Digunakan untuk login pelanggan</small>
          </div>

          <!-- Password -->
          <div class="col-md-6">
            <label class="form-label">
                Password
                <span id="infoPassword" class="text-muted">
                    (kosongkan jika tidak diubah)
                </span>
            </label>
            <input type="password" class="form-control" id="password">

          </div>

          <!-- Nomor KWH -->
          <div class="col-md-6">
            <label class="form-label">Nomor KWH</label>
            <input type="text" class="form-control" id="nomor_kwh">
            <small class="text-muted">Nomor meter pelanggan</small>
          </div>

          <!-- Nama -->
          <div class="col-md-6">
            <label class="form-label">Nama Pelanggan</label>
            <input type="text" class="form-control" id="nama_pelanggan">
          </div>

          <!-- Alamat -->
          <div class="col-12">
            <label class="form-label">Alamat Lengkap</label>
            <textarea class="form-control" id="alamat" rows="2"></textarea>
          </div>

          <!-- Tarif -->
          <div class="col-md-6">
            <label class="form-label">Tarif Listrik</label>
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

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Batal
        </button>
        <button class="btn btn-success" onclick="simpan()">
            <i class="bi bi-save"></i> Simpan Data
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


@endpush

@extends('layouts.admin')

@section('title','Data Tagihan')

@section('content')
<div class="card shadow-lg border-0">
    <!-- Header -->
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-white text-primary shadow-sm mb-1">
                <i class="bi bi-database-fill me-1"></i>
                Transaksi Tagihan
            </span>

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-receipt-cutoff me-2"></i>
                Data Tagihan Listrik
            </h5>

            <small class="text-white-50">
                Daftar tagihan listrik pelanggan per bulan & tahun
            </small>
        </div>
    </div>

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
                            <i class="bi bi-calendar-month me-1"></i>
                            Bulan
                        </th>

                        <th>
                            <i class="bi bi-calendar3 me-1"></i>
                            Tahun
                        </th>

                        <th class="text-end">
                            <i class="bi bi-speedometer2 me-1"></i>
                            Pemakaian (KWH)
                        </th>

                        <th>
                            <i class="bi bi-info-circle me-1"></i>
                            Status Pembayaran
                        </th>

                        <th width="15%">
                            <i class="bi bi-gear me-1"></i>
                            Aksi
                        </th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="modal">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">
            <i class="bi bi-receipt me-1"></i> Form Tagihan
        </h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="id_tagihan">

        <div class="mb-3">
            <label class="form-label">Pelanggan</label>
            <select id="id_pelanggan" class="form-select">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggan as $p)
                    <option value="{{ $p->id_pelanggan }}">
                        {{ $p->nama_pelanggan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Bulan</label>
                <select id="bulan" class="form-select">
                    @for($i=1;$i<=12;$i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tahun</label>
                <input type="number" id="tahun" class="form-control" value="{{ date('Y') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah Meter (KWH)</label>
            <input type="number" id="jumlah_meter" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Status Pembayaran</label>
            <select id="status" class="form-select">
                <option value="BELUM BAYAR">Belum Bayar</option>
                <option value="SUDAH BAYAR">Sudah Bayar</option>
            </select>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary" onclick="simpan()">Simpan</button>
      </div>

    </div>
  </div>
</div>
<div class="modal fade" id="modalBayar" tabindex="-1">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content shadow">

      <!-- HEADER -->
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title fw-semibold">
            <i class="bi bi-cash-stack me-1"></i>
            Konfirmasi Pembayaran Tagihan
        </h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <!-- BODY -->
      <div class="modal-body">
        <input type="hidden" id="bayar_id_tagihan">

        <div class="alert alert-info small mb-3">
            <i class="bi bi-info-circle me-1"></i>
            Pastikan data tagihan di bawah sudah benar sebelum melakukan pembayaran.
        </div>

        <table class="table table-borderless table-sm mb-0">
            <tr>
                <th class="text-muted" width="40%">Nama Pelanggan</th>
                <td class="fw-semibold" id="bayar_pelanggan"></td>
            </tr>
            <tr>
                <th class="text-muted">Periode</th>
                <td><span id="bayar_bulan"></span></td>
            </tr>
            <tr>
                <th class="text-muted">Pemakaian</th>
                <td><span id="bayar_meter"></span></td>
            </tr>
            <tr>
                <th class="text-muted">Tarif per KWH</th>
                <td id="bayar_tarif"></td>
            </tr>
            <tr>
                <th class="text-muted">Biaya Admin</th>
                <td id="biaya_admin"></td>
            </tr>
        </table>

        <hr>

        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold fs-6">
                Total yang harus dibayar
            </span>
            <span class="fs-5 fw-bold text-primary" id="bayar_total"></span>
        </div>
      </div>

      <!-- FOOTER -->
      <div class="modal-footer d-flex justify-content-between">
        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle"></i> Batal
        </button>
        <button class="btn btn-primary px-4" onclick="prosesBayar()">
            <i class="bi bi-check-circle me-1"></i>
            Konfirmasi Bayar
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
    ajax: "{{ route('admin.tagihan.data') }}",
    columns: [
        { data: 'DT_RowIndex', orderable:false, searchable:false },
        { data: 'pelanggan.nama_pelanggan' },
        { data: 'bulan' },
        { data: 'tahun' },
        { data: 'jumlah_meter' },
        { data: 'status_label' },
        { data: 'aksi', orderable:false, searchable:false }
    ]
});

function edit(id){
    $.get("{{ url('admin/tagihan') }}/" + id, res => {
        $('#id_tagihan').val(res.id_tagihan);
        $('#id_pelanggan').val(res.id_pelanggan);
        $('#bulan').val(res.bulan);
        $('#tahun').val(res.tahun);
        $('#jumlah_meter').val(res.jumlah_meter);
        $('#status').val(res.status);
        modal.show();
    });
}

function simpan(){
    let id = $('#id_tagihan').val();

    let url = id
        ? "{{ url('admin/tagihan/update') }}/" + id
        : "{{ route('admin.tagihan.store') }}";

    let data = {
        _token: "{{ csrf_token() }}",
        id_pelanggan: $('#id_pelanggan').val(),
        bulan: $('#bulan').val(),
        tahun: $('#tahun').val(),
        jumlah_meter: $('#jumlah_meter').val(),
        status: $('#status').val()
    };

    if(id) data._method = 'PUT';

    $.post(url, data, res => {
        Swal.fire('Sukses', res.message, 'success');
        modal.hide();
        tabel.ajax.reload(null,false);
    }).fail(err => {
        Swal.fire(
            'Error',
            err.responseJSON?.message ?? 'Terjadi kesalahan',
            'error'
        );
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

let modalBayar = new bootstrap.Modal(
    document.getElementById('modalBayar')
);

function bayar(id){
    $.get("{{ url('admin/tagihan') }}/" + id)
        .done(res => {
            $('#bayar_id_tagihan').val(res.id_tagihan);
            $('#bayar_pelanggan').text(res.nama_pelanggan);
            $('#bayar_bulan').text(res.bulan_nama);
            $('#bayar_meter').text(res.jumlah_meter + ' KWH');
            $('#bayar_tarif').text('Rp ' + Number(res.tarif_per_kwh).toLocaleString('id-ID'));
            $('#biaya_admin').text('Rp ' + Number(2500).toLocaleString('id-ID'));
            $('#bayar_total').text('Rp ' + Number(2500 + res.total_bayar).toLocaleString('id-ID'));

            modalBayar.show();
        })
        .fail(err => {
            console.error(err);
            alert('Gagal mengambil data tagihan');
        });
}

function prosesBayar() {
    $.post("{{ route('admin.pembayaran.store') }}", {
        _token: "{{ csrf_token() }}",
        id_tagihan: $('#bayar_id_tagihan').val()
    }, res => {
        Swal.fire('Sukses', res.message, 'success');
        $('#modalBayar').modal('hide');
        tabel.ajax.reload(null, false);
    }).fail(err => {
        Swal.fire(
            'Error',
            err.responseJSON?.message ?? 'Gagal membayar',
            'error'
        );
    });
}

</script>
@endpush

@extends('layouts.app')

@section('title', 'Harga')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title fw-bold mb-0 text-primary">Daftar Harga</h5>

                    <form action="{{ route('harga.index') }}" method="GET" class="d-flex" style="gap: 0.5rem;">
                        <input type="text" name="search" class="form-control" placeholder="Cari Nama Menu..."
                            value="{{ request('search') }}">
                        <button type="submit" class="btn btn-outline-primary"><i class="fa fa-search"></i></button>
                    </form>
                </div>
                <div class="table-responsive mt-4">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3 text-center">
                        <tr>
                            <th scope="col" class="px-0 text-muted">No</th>
                            <th scope="col" class="px-0 text-muted">Nama Menu</th>
                            <th scope="col" class="px-0 text-muted">Harga</th>
                            <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                        </tr>
                        <tbody>
                            @foreach($hargas as $index => $harga)
                            <tr>
                                <td class="px-3">{{ $index + 1 }}</td>
                                <td class="px-3">{{ $harga->nama_menu }}</td>
                                <td class="px-3">Rp{{ number_format($harga->harga, 0, ',', '.') }}/Kg</td>
                                <td class="px-3 text-end">
                                    <!-- <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $harga->id }}"
                                        data-nama_menu="{{ $harga->nama_menu }}" data-harga="{{ $harga->harga }}"
                                        data-bs-toggle="modal" data-bs-target="#modal_edit_harga">
                                        Edit
                                    </button>
                                    <button class="btn btn-sm btn-info lihat-btn" data-id="{{ $harga->id }}"
                                        data-bs-toggle="modal" data-bs-target="#modal_lihat_harga">
                                        Lihat
                                    </button> -->
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $hargas->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal_edit_harga" tabindex="-1" aria-labelledby="modal_edit_harga" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Harga</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editHargaForm" action="{{ route('harga.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" id="menu_id" name="menu_id">

                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu</label>
                        <input class="form-control" type="text" id="nama_menu" name="nama_menu" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="harga_awal" class="form-label">Harga Awal</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="harga_awal" name="harga_awal" min="0"
                                placeholder="0" aria-label="harga_awal" disabled>
                            <span class="input-group-text">/Kg</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="harga_update" class="form-label">Update Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="update_harga" name="update_harga" min="0"
                                placeholder="0" aria-label="update_harga" required>
                            <span class="input-group-text">/Kg</span>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>


<!-- Modal lihat harga-->
<div class="modal fade" id="modal_lihat_harga" tabindex="-1" aria-labelledby="modal_lihat_harga" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">History Perubahan Harga</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table mb-0 text-nowrap varient-table align-middle fs-3 text-center">
                    <tr>
                        <th scope="col" class="px-0 text-muted">No</th>
                        <th scope="col" class="px-0 text-muted">Nama Menu</th>
                        <th scope="col" class="px-0 text-muted">Harga</th>
                        <th scope="col" class="px-0 text-muted">Tanggal Awal</th>
                        <th scope="col" class="px-0 text-muted">Tanggal Akhir</th>
                        <th scope="col" class="px-0 text-muted">Tanggal Update</th>
                        <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                    </tr>
                    <tbody>

                    </tbody>
                </table>
                <div class="mt-3">
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.edit-btn').on('click', function() {
        let id = $(this).data('id');
        let nama_menu = $(this).data('nama_menu');
        let harga = $(this).data('harga');

        $('#menu_id').val(id);
        $('#nama_menu').val(nama_menu);
        $('#harga_awal').val(harga);
        $('#update_harga').val('');
    });


    $('.lihat-btn').on('click', function() {
        let menuId = $(this).data('id');
        $('#modal_lihat_harga tbody').html('');

        $.ajax({
            url: "{{ route('history.harga') }}",
            method: "GET",
            data: {
                menu_id: menuId
            },
            success: function(res) {
                let tbody = '';
                let no = 1;
                console.log(res);

                res.forEach(function(item) {

                    tbody += `
                        <tr>
                            <td>${no++}</td>
                            <td>${item.nama_menu}</td>
                            <td>Rp${Number(item.harga).toLocaleString('id-ID')}</td>
                            <td>${item.tanggal_awal}</td>
                            <td>${item.tanggal_akhir ?? '-'}</td>
                            <td>${item.created_at}</td>
                            <td>-</td>
                        </tr>
                    `;
                });

                $('#modal_lihat_harga tbody').html(tbody);
            }
        });
    });
});
</script>
@endpush
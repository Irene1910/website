@extends('layouts.app')

@section('title', 'Stok')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4 text-primary">Daftar Stok</h5>
                <div class="d-flex justify-content-end">
                    <a href="{{ route('stok.riwayat') }}" class="btn btn-primary">Riwayat</a>
                </div>
                <div class="table-responsive mt-4">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3 text-center">
                        <tr>
                            <th scope="col" class="px-0 text-muted">No</th>
                            <th scope="col" class="px-0 text-muted">Nama Menu</th>
                            <th scope="col" class="px-0 text-muted">Stok</th>
                            <th scope="col" class="px-0 text-muted">Tanggal</th>
                            <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                        </tr>
                        <tbody>
                            @foreach($stoks as $index => $stok)
                            <tr>
                                <td class="px-3">{{ $index + 1 }}</td>
                                <td class="px-3">{{ $stok->nama_menu }}</td>
                                <td class="px-3">{{ $stok->jumlah_stok }}</td>
                                <td class="px-3">{{ $stok->tanggal }}</td>
                                <td class="px-3 text-end">
                                    <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $stok->id }}"
                                        data-nama_menu="{{ $stok->nama_menu }}"
                                        data-jumlah_stok="{{ $stok->jumlah_stok }}" data-bs-toggle="modal"
                                        data-bs-target="#modal_edit_stok">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $stoks->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Stok -->
<div class="modal fade" id="modal_edit_stok" tabindex="-1" aria-labelledby="modal_edit_stok" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Stok</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('stok.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="menu_id" name="menu_id">
                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu</label>
                        <input class="form-control" type="text" id="nama_menu" name="nama_menu" disabled>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_stok_awal" class="form-label">Stok Awal</label>
                        <input type="number" class="form-control" id="jumlah_stok_awal" name="jumlah_stok_awal"
                            disabled>
                    </div>
                    <div class="mb-3">
                        <label for="jumlah_stok_update" class="form-label">Update Stok</label>
                        <input type="number" class="form-control" id="jumlah_stok_update" name="jumlah_stok" min="0"
                            placeholder="0" required>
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

@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('.edit-btn').on('click', function() {
        var id = $(this).data('id');
        var nama_menu = $(this).data('nama_menu');
        var jumlah_stok_awal = $(this).data('jumlah_stok');

        $('#menu_id').val(id);
        $('#nama_menu').val(nama_menu);
        $('#jumlah_stok_awal').val(jumlah_stok_awal);
    });
});
</script>
@endpush
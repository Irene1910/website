@extends('layouts.app')

@section('title', 'Menu')

@section('content')
<div class="body-wrapper-inner">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4 text-primary">Daftar Menu</h5>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <button class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#modal_tambah_menu">Tambah</button>

                    <form action="{{ route('menu.index') }}" method="GET" class="d-flex" style="gap: 0.5rem;">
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
                            <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                        </tr>
                        <tbody>
                            @foreach($menus as $index => $menu)
                            <tr>
                                <td class="px-3">{{ $index + 1 }}</td>
                                <td class="px-3">{{ $menu->nama_menu }}</td>
                                <td class="px-3 text-end">
                                    <button class="btn btn-sm btn-warning">Edit</button>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $menus->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modal_tambah_menu" tabindex="-1" aria-labelledby="modal_tambah_menu" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="label_tambah_menu">Tambah Menu</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('menu.store') }}" method="POST">
                    @csrf
                    <input type="hidden" id="menu_id" name="id">
                    <div class="mb-3">
                        <label for="nama_menu" class="form-label">Nama Menu</label>
                        <input class="form-control" type="text" id="nama_menu" name="nama_menu"
                            placeholder="Masukan nama menu..." required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga Jual</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" class="form-control" id="harga" name="harga" min="0" placeholder="0"
                                aria-label="Harga" required>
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
@endsection

@push('scripts')

@endpush
@extends('layouts.app')

@section('title', 'Riwayat Stok')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4 text-primary">Riwayat Stok</h5>
                <form method="GET" action="">
                    <div class="row g-3 align-items-end">

                        {{-- Nama Menu --}}
                        <div class="col-md-3">
                            <label class="form-label">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" value="{{ request('nama_menu') }}"
                                placeholder="Cari menu...">
                        </div>

                        {{-- Tipe --}}
                        <div class="col-md-2">
                            <label class="form-label">Tipe</label>
                            <select name="tipe" class="form-select">
                                <option value="">Semua</option>
                                <option value="1" {{ request('tipe') === '1' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>
                                <option value="0" {{ request('tipe') === '0' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                                <option value="2" {{ request('tipe') === '2' ? 'selected' : '' }}>
                                    Update
                                </option>
                            </select>
                        </div>

                        {{-- Tanggal Awal --}}
                        <div class="col-md-2">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="tanggal_awal" class="form-control"
                                value="{{ request('tanggal_awal') }}">
                        </div>

                        {{-- Tanggal Akhir --}}
                        <div class="col-md-2">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" class="form-control"
                                value="{{ request('tanggal_akhir') }}">
                        </div>

                        {{-- Button --}}
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100"><i class="fa fa-search"></i></button>
                        </div>

                        <div class="col-md-1">
                            <a href="{{ url()->current() }}" class="btn btn-danger w-100">
                                <i class="fa fa-close"></i>
                            </a>
                        </div>

                    </div>
                </form>


                <div class="table-responsive mt-4">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3 text-center">
                        <tr>
                            <th scope="col" class="px-0 text-muted">No</th>
                            <th scope="col" class="px-0 text-muted">Nama Menu</th>
                            <th scope="col" class="px-0 text-muted">Deskripsi</th>
                            <th scope="col" class="px-0 text-muted">Tipe</th>
                            <th scope="col" class="px-0 text-muted">Jumlah</th>
                            <th scope="col" class="px-0 text-muted">Tanggal</th>
                        </tr>
                        <tbody>
                            @foreach($riwayat as $index => $item)
                            <tr>
                                <td class="px-3">{{ $index + 1 }}</td>
                                <td class="px-3">{{ $item->nama_menu }}</td>
                                <td class="px-3">{{ $item->deskripsi }}</td>
                                <td class="px-3">
                                    @if ($item->tipe == 1)
                                    <span class="badge bg-success">Pemasukan</span>
                                    @elseif ($item->tipe == 2)
                                    <span class="badge bg-warning">Update</span>
                                    @else
                                    <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>
                                <td class="px-3">{{ $item->jumlah }}</td>
                                <td class="px-3">{{ $item->created_at }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $riwayat->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')

@endpush
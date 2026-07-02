@extends('layouts.app')

@section('title', 'List Pesanan')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-4 text-primary">List Pesanan</h5>

                {{-- Filter --}}
                <form method="GET" action="{{ route('list_pesanan.index') }}" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="date" name="tanggal_awal" class="form-control"
                            value="{{ request('tanggal_awal') }}" placeholder="Tanggal Awal">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="tanggal_akhir" class="form-control"
                            value="{{ request('tanggal_akhir') }}" placeholder="Tanggal Akhir">
                    </div>
                    <div class="col-md-3">
                        <select name="status_pembayaran" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="1" {{ request('status_pembayaran') == '1' ? 'selected' : '' }}>Lunas</option>
                            <option value="0" {{ request('status_pembayaran') == '0' ? 'selected' : '' }}>Ngutang
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100"><i class="fa fa-search"></i></button>
                    </div>
                </form>

                <div class="table-responsive mt-4">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3 text-center">
                        <thead>
                            <tr>
                                <th class="text-muted">No</th>
                                <th class="text-muted">Kode Pesanan</th>
                                <th class="text-muted">Customer</th>
                                <th class="text-muted">Status</th>
                                <th class="text-muted text-center" colspan="2">Jumlah</th>
                                <th class="text-muted text-center" colspan="3">Pembayaran</th>
                                <th class="text-muted">Tanggal</th>
                                <th class="text-muted text-end">Aksi</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th class="text-muted">Total Item</th>
                                <th class="text-muted">Satuan/gram</th>
                                <th class="text-muted">Total</th>
                                <th class="text-muted">Total Bayar</th>
                                <th class="text-muted">Kembalian</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($list_pesanans as $index => $pesanan)
                            <tr>
                                <td>{{ $index + $list_pesanans->firstItem() }}</td>
                                <td>{{ $pesanan->kode_pesanan }}</td>
                                <td>{{ $pesanan->customer ?? '-' }}</td>
                                <td>
                                    @if($pesanan->status_pembayaran == 1)
                                    <span class="badge bg-success">Lunas</span>
                                    @elseif($pesanan->status_pembayaran == 0)
                                    <span class="badge bg-danger">Ngutang</span>
                                    @else
                                    <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                                <td>{{ $pesanan->total_item ?? '-' }}</td>
                                <td>{{ $pesanan->total_gram ?? '-' }}gr</td>
                                <td>Rp{{ number_format($pesanan->total ?? 0, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($pesanan->total_bayar ?? 0, 0, ',', '.') }}</td>
                                <td>
                                    Rp{{ number_format(
                                        $pesanan->status_pembayaran == 0 ? 0 : ($pesanan->kembalian ?? 0),
                                        0, ',', '.'
                                    ) }}
                                </td>

                                <td>{{ $pesanan->created_at ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('detail_pesanan.index', ['id_pesanan' => $pesanan->id]) }}"
                                        class="btn btn-primary btn-sm">
                                        Lihat
                                    </a>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-3">
                        {{ $list_pesanans->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
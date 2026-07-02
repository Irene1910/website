@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid d-flex justify-content-center">
        <div class="card shadow-sm" style="width: 600px;">
            <div class="card-body p-3">

                {{-- Header Struk --}}
                <div class="text-center mb-3">
                    <h6 class="fw-bold mb-1">TOKO MAJU JAYA</h6>
                    <small>
                        Jl. Merdeka No.10<br>
                        Telp: 0812-3456-7890
                    </small>
                </div>

                <hr class="my-2">

                {{-- Info Pesanan --}}
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Kode</span>
                        <span>{{ $pesanan->kode_pesanan }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Customer</span>
                        <span>{{ $pesanan->customer }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tanggal</span>
                        <span>{{ $pesanan->created_at }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Kasir</span>
                        <span>{{ $pesanan->user_id }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Status Pembayaran</span>
                        <span>
                            @if ($pesanan->status_pembayaran == 1)
                            <span class="badge bg-success">Lunas</span>
                            @else
                            <span class="badge bg-danger">Ngutang</span>
                            @endif
                        </span>
                    </div>
                </div>

                <hr class="my-2">

                {{-- Daftar Produk --}}
                <div class="mb-2">
                    <div class="fw-bold">Item</div>

                    @foreach ($detail as $item)
                    <div class="mt-2">
                        <div>{{ $item->nama_menu }}</div>
                        <div class="d-flex justify-content-between">
                            <small>
                                {{ $item->jumlah }} x Rp{{ number_format($item->harga_per_kg, 0, ',', '.') }}/Kg
                            </small>
                            <small>
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>


                <hr class="my-2">
                @php
                $total = $item->subtotal;
                $bayar = $pesanan->total_bayar;
                $kurangBayar = max(0, $total - $bayar);
                $total = $item->subtotal;
                $bayar = $pesanan->total_bayar;

                if ($pesanan->status_pembayaran == 0) {
                // Belum lunas
                $kembalian = 0;
                $kurangBayar = max(0, $total - $bayar);
                } else {
                // Lunas
                $kurangBayar = 0;
                $kembalian = max(0, $bayar - $total);
                }
                @endphp

                {{-- Total --}}
                <div class="mb-2">
                    <div class="d-flex justify-content-between">
                        <span>Total</span>
                        <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <hr class="my-2">

                {{-- Pembayaran --}}
                <div class="mb-2">

                    <div class="d-flex justify-content-between">
                        <span>Bayar</span>
                        <span>Rp{{ number_format($bayar, 0, ',', '.') }}</span>
                    </div>

                    @if ($pesanan->status_pembayaran == 0)
                    <div class="d-flex justify-content-between">
                        <span>Kurang Bayar</span>
                        <span>Rp{{ number_format(max(0, $total - $bayar), 0, ',', '.') }}</span>
                    </div>
                    @endif


                    <div class="d-flex justify-content-between">
                        <span>Kembali</span>
                        <span>Rp{{ number_format($kembalian, 0, ',', '.') }}</span>
                    </div>

                </div>


                <hr class="my-2">

                {{-- Tombol --}}
                <div class="text-end mt-3 d-print-none">
                    <button onclick="window.print()" class="btn btn-sm btn-primary">
                        Lunas
                    </button>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
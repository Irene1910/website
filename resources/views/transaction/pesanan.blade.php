@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
<div class="body-wrapper-inner py-4">
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row">
                    {{-- CART --}}
                    <div class="col-lg-5 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header fw-bold bg-light">
                                Keranjang
                            </div>
                            <div class="p-3">
                                <div class="mb-2 d-flex align-items-center">
                                    <div class="me-2 fw-semibold">Tanggal :</div>
                                    <span id="tanggalSekarang" class="text-muted"></span>
                                </div>

                                <div class="mb-2 d-flex align-items-center">
                                    <div class="me-2 fw-semibold">Customer :</div>
                                    <input type="text" name="customer" class="form-control form-control-sm customer"
                                        style="flex:1" placeholder="Nama customer...">
                                </div>
                            </div>

                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover mb-0 align-middle">
                                        <thead class="table-light">
                                            <tr class="text-center">
                                                <th>No</th>
                                                <th class="text-start">Menu</th>
                                                <th style="width: 130px">Jumlah</th>
                                                <th style="width: 130px">Gram</th>
                                                <th style="width: 90px">Subtotal</th>
                                                <th style="width: 40px"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="cartBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Pembayaran</span>
                                    <select name="status_pembayaran"
                                        class="form-select form-select-sm status_pembayaran" style="width:200px">
                                        <option value="1">Lunas</option>
                                        <option value="0">Ngutang</option>
                                    </select>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Bayar</span>
                                    <div class="input-group input-group-sm" style="width:250px">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control form-control-sm" id="bayar"
                                            name="bayar" min="0" placeholder="0" aria-label="bayar">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold text-primary" id="cartTotal">Rp0</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-bold">Kembalian</span>
                                    <span class="fw-bold text-primary kembalian" id="kembalian">Rp0</span>
                                </div>
                                <button type="button" id="checkoutBtn" class="btn btn-success w-100">
                                    Checkout
                                </button>

                            </div>
                        </div>
                    </div>

                    {{-- DAFTAR PRODUK --}}
                    <div class="col-lg-7">
                        <form method="GET" action="" class="mb-4">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Nama Menu</label>
                                    <input type="text" name="nama_menu" class="form-control"
                                        value="{{ request('nama_menu') }}" placeholder="Cari menu...">
                                </div>

                                <div class="col-md-1">
                                    <button class="btn btn-primary w-100">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>

                                <div class="col-md-1">
                                    <a href="{{ url()->current() }}" class="btn btn-outline-danger w-100">
                                        <i class="fa fa-close"></i>
                                    </a>
                                </div>
                            </div>
                        </form>

                        <div class="container-fluid px-0">
                            <div
                                class="row g-0 py-2 px-3 bg-light border-top border-bottom d-none d-md-flex fw-bold text-muted small">
                                <div class="col-md-5">MENU</div>
                                <div class="col-md-3">HARGA</div>
                                <div class="col-md-2 text-center">STOK</div>
                                <div class="col-md-2 text-end">AKSI</div>
                            </div>

                            @foreach($menus as $menu)
                            <div class="row g-0 align-items-center py-3 px-3 border-bottom bg-white item-row">
                                <div class="col-12 col-md-5 mb-2 mb-md-0">
                                    <div class="fw-bold text-dark">{{ $menu->nama_menu }}</div>
                                    <span
                                        class="d-md-none badge rounded-pill {{ $menu->sisa > 0 ? 'bg-success' : 'bg-danger' }} "
                                        style="font-size: 0.7rem;">
                                        {{ $menu->sisa > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                </div>

                                <div class="col-6 col-md-3">
                                    <span
                                        class="fw-bold text-primary">Rp{{ number_format($menu->harga,0,',','.') }}</span>
                                    <small class="text-muted">/Kg</small>
                                </div>

                                <div class="col-6 col-md-2 text-md-center">
                                    <span class="text-muted d-md-none small">Sisa: </span>
                                    <span
                                        class="fw-semibold {{ $menu->sisa < 5 ? 'text-danger' : '' }}">{{ $menu->sisa }}</span>
                                </div>

                                <div class="col-12 col-md-2 text-end mt-3 mt-md-0">
                                    <button class="btn btn-outline-primary btn-sm rounded-pill px-3 w-100 add-to-cart"
                                        data-id="{{ $menu->id }}" data-nama="{{ $menu->nama_menu }}"
                                        data-harga="{{ $menu->harga }}" data-sisa="{{ $menu->sisa }}">
                                        Tambah
                                    </button>
                                </div>
                            </div>
                            @endforeach
                            <div class="mt-3">
                                {{ $menus->withQueryString()->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function updateTanggal() {
        const now = new Date();
        const tanggal = String(now.getDate()).padStart(2, '0') + '-' +
            String(now.getMonth() + 1).padStart(2, '0') + '-' +
            now.getFullYear() + ' ' +
            String(now.getHours()).padStart(2, '0') + ':' +
            String(now.getMinutes()).padStart(2, '0') + ':' +
            String(now.getSeconds()).padStart(2, '0');
        $('#tanggalSekarang').text(tanggal);
    }
    updateTanggal();
    setInterval(updateTanggal, 1000);

    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    renderCart();

    function saveCart() {
        localStorage.setItem('cart', JSON.stringify(cart));
    }

    function renderCart() {
        let tbody = '';
        let total = 0;

        cart.forEach((item, index) => {
            total += item.subtotal;
            tbody += `<tr>
                <td class="text-center">${index + 1}</td>
                <td>
                    <div class="fw-semibold" id="nama_menu">${item.nama}</div>
                    <small class="text-muted">Rp${item.harga.toLocaleString('id-ID')}/Kg</small>
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm qty-input" 
                           data-id="${item.id}" value="${item.qty}" min="1" step="1">
                </td>
                <td>
                    <input type="number" class="form-control form-control-sm gram-input" 
                           data-id="${item.id}" value="${item.gram}" min="0" 
                           max="${item.sisa}" step="1" placeholder="0">
                </td>
                <td class="text-end fw-semibold subtotal">
                    Rp${item.subtotal.toLocaleString('id-ID')}
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-item" data-id="${item.id}">&times;</button>
                </td>
            </tr>`;
        });

        $('#cartBody').html(tbody);
        $('#cartTotal').text('Rp' + total.toLocaleString('id-ID'));
        saveCart();

    }

    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        const harga = $(this).data('harga');
        const sisa = $(this).data('sisa');

        let item = cart.find(i => i.id === id);

        if (!item) {
            if (sisa <= 0) {
                alert('Stok tidak tersedia');
                return;
            }
            cart.push({
                id,
                nama,
                harga,
                qty: 1,
                gram: '',
                subtotal: 0,
                sisa
            });

        } else {
            let newQty = item.qty + 1;
            if (newQty > item.sisa) {
                alert('Stok tidak cukup');
            } else {
                item.qty = newQty;
            }
        }

        renderCart();
    });

    $(document).on('click', '.remove-item', function() {
        const id = $(this).data('id');
        cart = cart.filter(i => i.id !== id);
        renderCart();
    });

    $(document).on('keyup', '.gram-input', function() {
        const id = $(this).data('id');
        const val = parseInt($(this).val()) || 0;

        const item = cart.find(i => i.id === id);
        if (!item) return;

        item.gram = val;
        item.subtotal = (item.harga / 1000) * val;

        $(this).closest('tr').find('.subtotal').text('Rp' + item.subtotal.toLocaleString('id-ID'));
        updateTotal();
    });

    $('#bayar').on('keyup', updateTotal);


    $(document).on('change', '.qty-input', function() {
        const id = $(this).data('id');
        const item = cart.find(i => i.id === id);
        if (!item) return;

        let val = parseInt($(this).val()) || 1;
        if (val > item.sisa) {
            alert('Stok tidak cukup');
            val = item.sisa;
            $(this).val(val);
        }

        item.qty = val;
        item.subtotal = (item.harga / 1000) * (item.gram || 0);
        renderCart();
    });


    function updateTotal() {
        const total = cart.reduce((sum, item) => sum + item.subtotal, 0);
        $('#cartTotal').text('Rp' + total.toLocaleString('id-ID'));

        const bayarVal = $('#bayar').val();

        if (bayarVal === '' || Number(bayarVal) === 0) {
            return;
        }

        const bayar = Number(bayarVal);
        const kembalian = bayar - total;

        const formattedKembalian =
            kembalian < 0 ?
            '-Rp' + Math.abs(kembalian).toLocaleString('id-ID') :
            'Rp' + kembalian.toLocaleString('id-ID');

        $('#kembalian').text(formattedKembalian);
    }

    function getTotal() {
        return cart.reduce((sum, item) => sum + item.subtotal, 0);
    }

    function getKembalian() {
        const total = getTotal();
        const bayar = Number($('#bayar').val()) || 0;
        return bayar - total;
    }

    function getTotalGram() {
        return cart.reduce((sum, item) => sum + (Number(item.gram) || 0), 0);
    }

    function getTotalItem() {
        return cart.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);
    }

    $('#checkoutBtn').on('click', function() {

        if (cart.length === 0) {
            alert('Keranjang kosong');
            return;
        }

        const totalGram = getTotalGram();
        const total = getTotal();
        const kembalianNumber = getKembalian();
        const totalItem = getTotalItem();

        const payload = {
            customer: $('.customer').val(),
            status_pembayaran: $('.status_pembayaran').val(),
            bayar: Number($('#bayar').val()) || 0,
            total: total,
            total_gram: totalGram,
            total_item: totalItem,
            kembalian: kembalianNumber,
            items: cart.map(item => ({
                menu_id: item.id,
                nama_menu: item.nama,
                qty: item.qty,
                gram: item.gram,
                subtotal: item.subtotal,
                harga: item.harga
            }))
        };

        $.ajax({
            url: "{{ route('pesanan.store') }}",
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            contentType: "application/json",
            data: JSON.stringify(payload),
            success: function() {
                localStorage.removeItem('cart');
                location.reload();
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('Gagal checkout');
            }
        });
    });


});
</script>
@endpush
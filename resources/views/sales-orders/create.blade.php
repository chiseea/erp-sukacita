
@extends('layouts.app')

@section('title', 'Tambah Sales Order - Sukacita ERP')
@section('page-heading', 'Tambah Sales Order')

@section('content')

<div class="content">

    <div class="content-header">
        <h3>Form Tambah Sales Order</h3>
        <a href="{{ route('sales-orders.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales-orders.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Tanggal Pesanan</label>
            <input type="date" name="order_date"
                   value="{{ old('order_date', date('Y-m-d')) }}" required>
        </div>

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="customer_id" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->customer_id }}"
                        {{ old('customer_id') == $customer->customer_id ? 'selected' : '' }}>
                        {{ $customer->customer_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <h3>Detail Produk</h3>

        <div id="product-container">
            @foreach(old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']]) as $i => $item)
                <div class="product-row">
                    <div class="form-group">
                        <label>Produk</label>
                        <select name="products[{{ $i }}][product_id]" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->product_id }}"
                                    {{ $item['product_id'] == $product->product_id ? 'selected' : '' }}>
                                    {{ $product->product_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number"
                               name="products[{{ $i }}][quantity]"
                               min="1"
                               value="{{ $item['quantity'] }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Harga Satuan</label>
                        <input type="number"
                               name="products[{{ $i }}][unit_price]"
                               min="0"
                               step="0.01"
                               value="{{ $item['unit_price'] }}"
                               required>
                    </div>

                    <button type="button" class="btn btn-danger remove-product">
                        Hapus Produk
                    </button>
                </div>
            @endforeach
        </div>

        <button type="button" id="add-product" class="btn btn-secondary">
            + Tambah Produk
        </button>

        <br><br>

        <button type="submit" class="btn btn-primary">
            Simpan Sales Order
        </button>
    </form>

</div>

<script>
let productIndex = {{ count(old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']])) }};

document.getElementById('add-product').addEventListener('click', function () {
    const container = document.getElementById('product-container');

    const row = document.createElement('div');
    row.classList.add('product-row');

    row.innerHTML = `
        <div class="form-group">
            <label>Produk</label>
            <select name="products[${productIndex}][product_id]" required>
                <option value="">-- Pilih Produk --</option>
                @foreach($products as $product)
                    <option value="{{ $product->product_id }}">
                        {{ $product->product_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah</label>
            <input type="number" name="products[${productIndex}][quantity]" min="1" required>
        </div>

        <div class="form-group">
            <label>Harga Satuan</label>
            <input type="number" name="products[${productIndex}][unit_price]" min="0" step="0.01" required>
        </div>

        <button type="button" class="btn btn-danger remove-product">
            Hapus Produk
        </button>
    `;

    container.appendChild(row);
    productIndex++;
});

document.getElementById('product-container').addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-product')) {
        const rows = document.querySelectorAll('.product-row');

        if (rows.length > 1) {
            e.target.closest('.product-row').remove();
        } else {
            alert('Minimal harus ada satu produk.');
        }
    }
});
</script>

@endsection

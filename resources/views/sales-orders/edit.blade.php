
@extends('layouts.app')

@section('title', 'Edit Sales Order - Sukacita ERP')
@section('page-heading', 'Edit Sales Order')

@section('content')

<div class="content">

    <div class="content-header">
        <div>
            <h3>Edit Sales Order</h3>
            <p style="color:#64748b; margin-top:7px;">
                SO-{{ $salesOrder->so_id }}
            </p>
        </div>

        <a href="{{ route('sales-orders.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales-orders.update', $salesOrder->so_id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Tanggal Sales Order</label>
            <input type="date"
                   name="order_date"
                   value="{{ old('order_date', \Carbon\Carbon::parse($salesOrder->order_date)->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Pelanggan</label>
            <select name="customer_id" required>
                <option value="">-- Pilih Pelanggan --</option>

                @foreach ($customers as $customer)
                    <option value="{{ $customer->customer_id }}"
                        @selected(old('customer_id', $salesOrder->customer_id) == $customer->customer_id)>
                        {{ $customer->customer_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <hr style="margin:25px 0;">

        <div class="content-header">
            <h3>Detail Produk</h3>

            <button type="button"
                    class="btn btn-primary"
                    id="add-product">
                + Tambah Produk
            </button>
        </div>

        <div id="product-list">

            @php
                $oldProducts = old('products');
            @endphp

            @if (is_array($oldProducts))

                @foreach ($oldProducts as $index => $oldProduct)
                    <div class="product-row"
                         style="display:flex; gap:15px; align-items:end; margin-bottom:15px; flex-wrap:wrap;">

                        <div class="form-group" style="flex:2; min-width:220px;">
                            <label>Produk</label>

                            <select name="products[{{ $index }}][product_id]" required>
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}"
                                        @selected($oldProduct['product_id'] == $product->product_id)>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="flex:1; min-width:120px;">
                            <label>Jumlah</label>

                            <input type="number"
                                   name="products[{{ $index }}][quantity]"
                                   min="1"
                                   value="{{ $oldProduct['quantity'] }}"
                                   required>
                        </div>

                        <div class="form-group" style="flex:1; min-width:150px;">
                            <label>Harga Satuan</label>

                            <input type="number"
                                   name="products[{{ $index }}][unit_price]"
                                   min="0"
                                   step="0.01"
                                   value="{{ $oldProduct['unit_price'] }}"
                                   required>
                        </div>

                        <button type="button"
                                class="btn btn-danger remove-product"
                                style="margin-bottom:15px;">
                            Hapus
                        </button>
                    </div>
                @endforeach

            @else

                @foreach ($salesOrder->details as $index => $detail)
                    <div class="product-row"
                         style="display:flex; gap:15px; align-items:end; margin-bottom:15px; flex-wrap:wrap;">

                        <div class="form-group" style="flex:2; min-width:220px;">
                            <label>Produk</label>

                            <select name="products[{{ $index }}][product_id]" required>
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}"
                                        @selected($detail->product_id == $product->product_id)>
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="flex:1; min-width:120px;">
                            <label>Jumlah</label>

                            <input type="number"
                                   name="products[{{ $index }}][quantity]"
                                   min="1"
                                   value="{{ $detail->quantity }}"
                                   required>
                        </div>

                        <div class="form-group" style="flex:1; min-width:150px;">
                            <label>Harga Satuan</label>

                            <input type="number"
                                   name="products[{{ $index }}][unit_price]"
                                   min="0"
                                   step="0.01"
                                   value="{{ $detail->unit_price }}"
                                   required>
                        </div>

                        <button type="button"
                                class="btn btn-danger remove-product"
                                style="margin-bottom:15px;">
                            Hapus
                        </button>
                    </div>
                @endforeach

            @endif

        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('sales-orders.index') }}" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<template id="product-template">
    <div class="product-row"
         style="display:flex; gap:15px; align-items:end; margin-bottom:15px; flex-wrap:wrap;">

        <div class="form-group" style="flex:2; min-width:220px;">
            <label>Produk</label>

            <select name="products[__INDEX__][product_id]" required>
                <option value="">-- Pilih Produk --</option>

                @foreach ($products as $product)
                    <option value="{{ $product->product_id }}">
                        {{ $product->product_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="flex:1; min-width:120px;">
            <label>Jumlah</label>

            <input type="number"
                   name="products[__INDEX__][quantity]"
                   min="1"
                   value="1"
                   required>
        </div>

        <div class="form-group" style="flex:1; min-width:150px;">
            <label>Harga Satuan</label>

            <input type="number"
                   name="products[__INDEX__][unit_price]"
                   min="0"
                   step="0.01"
                   value="0"
                   required>
        </div>

        <button type="button"
                class="btn btn-danger remove-product"
                style="margin-bottom:15px;">
            Hapus
        </button>
    </div>
</template>

<script>
    let productIndex = {{ is_array(old('products'))
        ? count(old('products'))
        : $salesOrder->details->count() }};

    document.getElementById('add-product').addEventListener('click', function () {
        const template = document.getElementById('product-template');
        const html = template.innerHTML.replaceAll('__INDEX__', productIndex);

        document.getElementById('product-list')
            .insertAdjacentHTML('beforeend', html);

        productIndex++;
    });

    document.getElementById('product-list').addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-product')) {
            const rows = document.querySelectorAll('#product-list .product-row');

            if (rows.length > 1) {
                event.target.closest('.product-row').remove();
            } else {
                alert('Minimal harus ada satu produk.');
            }
        }
    });
</script>

@endsection


@extends('layouts.app')

@section('title', 'Edit Sales Order - Sukacita ERP')
@section('page-heading', 'Edit Sales Order')

@section('content')

<style>
    .so-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .so-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
    }

    .so-header,
    .so-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .so-header h3,
    .so-section-header h3 {
        margin: 0;
        color: #172b4d;
        font-size: 18px;
        font-weight: 700;
    }

    .so-description {
        margin: 6px 0 0;
        color: #718096;
        font-size: 13px;
    }

    .so-number {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 10px;
        border-radius: 6px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
    }

    .so-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .so-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .so-field label {
        font-size: 13px;
        font-weight: 600;
        color: #344054;
    }

    .so-field input,
    .so-field select {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 7px;
        background: #fff;
        color: #344054;
        font-size: 14px;
        box-sizing: border-box;
    }

    .so-field input:focus,
    .so-field select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .so-section-header {
        margin-bottom: 18px;
    }

    .product-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .product-row {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(100px, .8fr)
                               minmax(140px, 1fr) auto;
        gap: 14px;
        align-items: end;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
    }

    .product-number {
        grid-column: 1 / -1;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: -5px;
    }

    .so-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .so-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 40px;
        padding: 10px 17px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .so-btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .so-btn-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .so-btn-secondary {
        background: #64748b;
        color: #fff;
    }

    .so-btn-secondary:hover {
        background: #475569;
        color: #fff;
    }

    .so-btn-danger {
        background: #fee2e2;
        color: #b91c1c;
        min-height: 42px;
    }

    .so-btn-danger:hover {
        background: #fecaca;
    }

    .so-btn-add {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    .so-btn-add:hover {
        background: #dbeafe;
    }

    .so-alert {
        padding: 14px 18px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .so-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .so-footer {
        padding: 18px 24px;
    }

    @media (max-width: 768px) {
        .so-grid {
            grid-template-columns: 1fr;
        }

        .product-row {
            grid-template-columns: 1fr 1fr;
        }

        .product-row .so-field:first-of-type {
            grid-column: 1 / -1;
        }

        .product-row .so-btn-danger {
            grid-column: 1 / -1;
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .so-card {
            padding: 16px;
        }

        .product-row {
            grid-template-columns: 1fr;
        }

        .product-row .so-field:first-of-type,
        .product-row .so-btn-danger {
            grid-column: auto;
        }

        .so-actions .so-btn {
            width: 100%;
        }
    }
</style>

@php
    $oldProducts = old('products');

    $formProducts = is_array($oldProducts) && count($oldProducts) > 0
        ? $oldProducts
        : $salesOrder->details->map(function ($detail) {
            return [
                'product_id' => $detail->product_id,
                'quantity' => $detail->quantity,
                'unit_price' => $detail->unit_price,
            ];
        })->toArray();

    if (count($formProducts) === 0) {
        $formProducts = [
            [
                'product_id' => '',
                'quantity' => 1,
                'unit_price' => '',
            ]
        ];
    }
@endphp

<div class="content so-page">

    {{-- Header --}}
    <div class="so-header">
        <div>
            <h3>Edit Sales Order</h3>
            <p class="so-description">
                Perbarui informasi pesanan dan detail produk pelanggan.
            </p>
            <span class="so-number">
                SO-{{ $salesOrder->so_id }}
            </span>
        </div>

        <a href="{{ route('sales-orders.index') }}"
           class="so-btn so-btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Error Validasi --}}
    @if ($errors->any())
        <div class="so-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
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

        {{-- Informasi Sales Order --}}
        <div class="so-card">

            <div class="so-section-header">
                <div>
                    <h3>Informasi Sales Order</h3>
                    <p class="so-description">
                        Perbarui tanggal pesanan dan informasi pelanggan.
                    </p>
                </div>
            </div>

            <div class="so-grid">

                <div class="so-field">
                    <label for="order_date">Tanggal Sales Order</label>

                    <input
                        type="date"
                        id="order_date"
                        name="order_date"
                        value="{{ old('order_date', \Carbon\Carbon::parse($salesOrder->order_date)->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="so-field">
                    <label for="customer_id">Pelanggan</label>

                    <select id="customer_id" name="customer_id" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach ($customers as $customer)
                            <option
                                value="{{ $customer->customer_id }}"
                                @selected(old('customer_id', $salesOrder->customer_id) == $customer->customer_id)
                            >
                                {{ $customer->customer_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        {{-- Detail Produk --}}
        <div class="so-card">

            <div class="so-section-header">
                <div>
                    <h3>Detail Produk</h3>
                    <p class="so-description">
                        Perbarui produk, jumlah, dan harga satuan pesanan.
                    </p>
                </div>

                <button type="button"
                        class="so-btn so-btn-add"
                        id="add-product">
                    + Tambah Produk
                </button>
            </div>

            <div id="product-list" class="product-list">

                @foreach ($formProducts as $index => $item)

                    <div class="product-row">

                        <div class="product-number">
                            Produk {{ $index + 1 }}
                        </div>

                        <div class="so-field">
                            <label>Produk</label>

                            <select name="products[{{ $index }}][product_id]" required>
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option
                                        value="{{ $product->product_id }}"
                                        @selected(($item['product_id'] ?? '') == $product->product_id)
                                    >
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="so-field">
                            <label>Jumlah</label>

                            <input
                                type="number"
                                name="products[{{ $index }}][quantity]"
                                min="1"
                                value="{{ $item['quantity'] ?? 1 }}"
                                placeholder="Jumlah"
                                required
                            >
                        </div>

                        <div class="so-field">
                            <label>Harga Satuan (Rp)</label>

                            <input
                                type="number"
                                name="products[{{ $index }}][unit_price]"
                                min="0"
                                step="0.01"
                                value="{{ $item['unit_price'] ?? '' }}"
                                placeholder="Masukkan harga"
                                required
                            >
                        </div>

                        <button type="button"
                                class="so-btn so-btn-danger remove-product">
                            Hapus
                        </button>

                    </div>

                @endforeach

            </div>

            <p class="so-description" style="margin-top: 16px;">
                Pastikan perubahan produk, jumlah, dan harga sudah sesuai dengan pesanan pelanggan.
            </p>

        </div>

        {{-- Tombol Aksi --}}
        <div class="so-card so-footer">
            <div class="so-actions">

                <a href="{{ route('sales-orders.index') }}"
                   class="so-btn so-btn-secondary">
                    Batal
                </a>

                <button type="submit" class="so-btn so-btn-primary">
                    Simpan Perubahan
                </button>

            </div>
        </div>

    </form>

</div>

{{-- Template Produk Baru --}}
<template id="product-template">
    <div class="product-row">

        <div class="product-number">
            Produk Baru
        </div>

        <div class="so-field">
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

        <div class="so-field">
            <label>Jumlah</label>

            <input
                type="number"
                name="products[__INDEX__][quantity]"
                min="1"
                value="1"
                placeholder="Jumlah"
                required
            >
        </div>

        <div class="so-field">
            <label>Harga Satuan (Rp)</label>

            <input
                type="number"
                name="products[__INDEX__][unit_price]"
                min="0"
                step="0.01"
                placeholder="Masukkan harga"
                required
            >
        </div>

        <button type="button"
                class="so-btn so-btn-danger remove-product">
            Hapus
        </button>

    </div>
</template>

<script>
    let productIndex = {{ count($formProducts) }};

    const productList = document.getElementById('product-list');
    const addButton = document.getElementById('add-product');
    const productTemplate = document.getElementById('product-template');

    // Tambah produk baru
    addButton.addEventListener('click', function () {

        const html = productTemplate.innerHTML.replaceAll(
            '__INDEX__',
            productIndex
        );

        productList.insertAdjacentHTML('beforeend', html);

        productIndex++;

        updateProductNumbers();
    });

    // Hapus produk
    productList.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-product');

        if (!removeButton) return;

        const rows = productList.querySelectorAll('.product-row');

        if (rows.length > 1) {
            removeButton.closest('.product-row').remove();
            updateProductNumbers();
        } else {
            alert('Minimal harus ada satu produk.');
        }
    });

    // Perbarui nomor urut produk
    function updateProductNumbers() {

        const rows = productList.querySelectorAll('.product-row');

        rows.forEach((row, index) => {
            const number = row.querySelector('.product-number');
            number.textContent = `Produk ${index + 1}`;
        });
    }

    updateProductNumbers();
</script>

@endsection

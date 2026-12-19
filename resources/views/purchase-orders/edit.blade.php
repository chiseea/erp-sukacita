
@extends('layouts.app')

@section('title', 'Edit Purchase Order - Sukacita ERP')
@section('page-heading', 'Edit Purchase Order')

@section('content')

<style>
    .po-form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .po-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }

    .po-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .po-card-header h3 {
        margin: 0;
        font-size: 18px;
        color: #1e293b;
    }

    .po-description {
        color: #64748b;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .po-form .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .po-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .po-form input,
    .po-form select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #334155;
        font-size: 14px;
        box-sizing: border-box;
    }

    .po-form input:focus,
    .po-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .po-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .po-product-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .po-product-row {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(130px, 1fr) minmax(150px, 1fr) auto;
        align-items: end;
        gap: 16px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .po-remove-btn {
        min-height: 43px;
        padding: 0 16px;
        border: none;
        border-radius: 7px;
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 600;
        cursor: pointer;
    }

    .po-remove-btn:hover {
        background: #fecaca;
    }

    .po-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .po-form-footer .btn {
        min-height: 42px;
        padding: 10px 18px;
    }

    .po-error-list {
        margin: 10px 0 0;
        padding-left: 20px;
    }

    .po-pr-field {
        background: #f8fafc !important;
        color: #64748b !important;
        cursor: not-allowed;
    }

    @media (max-width: 900px) {
        .po-info-grid {
            grid-template-columns: 1fr 1fr;
        }

        .po-product-row {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 600px) {
        .po-card {
            padding: 17px;
        }

        .po-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .po-info-grid,
        .po-product-row {
            grid-template-columns: 1fr;
        }

        .po-form-footer {
            flex-direction: column;
        }

        .po-form-footer .btn {
            width: 100%;
            text-align: center;
        }

        .po-remove-btn {
            width: 100%;
        }
    }
</style>

<div class="content">

    {{-- HEADER --}}
    <div class="content-header">
        <div>
            <h3>Edit Purchase Order</h3>
            <p style="color: #64748b; margin-top: 7px;">
                Perbarui informasi dan detail PO-{{ $purchaseOrder->po_id }}.
            </p>
        </div>

        <a href="{{ route('purchase-orders.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="po-error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $oldProducts = old('products',
            $purchaseOrder->details->map(function ($detail) {
                return [
                    'product_id' => $detail->product_id,
                    'ordered_quantity' => $detail->ordered_quantity,
                    'unit_price' => $detail->unit_price,
                ];
            })->values()->all()
        );

        if (empty($oldProducts)) {
            $oldProducts = [
                [
                    'product_id' => '',
                    'ordered_quantity' => 1,
                    'unit_price' => 0,
                ]
            ];
        }
    @endphp

    <form action="{{ route('purchase-orders.update', $purchaseOrder->po_id) }}"
          method="POST"
          class="po-form">

        @csrf
        @method('PUT')

        {{-- INFORMASI PURCHASE ORDER --}}
        <div class="po-card">

            <div class="po-card-header">
                <div>
                    <h3>Informasi Purchase Order</h3>
                    <p class="po-description">
                        Perbarui tanggal dan supplier untuk Purchase Order.
                    </p>
                </div>
            </div>

            <div class="po-info-grid">

                <div class="form-group">
                    <label for="po_date">Tanggal Purchase Order</label>

                    <input
                        type="date"
                        id="po_date"
                        name="po_date"
                        value="{{ old('po_date', $purchaseOrder->po_date) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="supplier_id">Supplier</label>

                    <select name="supplier_id" id="supplier_id" required>
                        <option value="">-- Pilih Supplier --</option>

                        @foreach ($suppliers as $supplier)
                            <option
                                value="{{ $supplier->supplier_id }}"
                                @selected(old('supplier_id', $purchaseOrder->supplier_id) == $supplier->supplier_id)
                            >
                                {{ $supplier->supplier_name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Purchase Request</label>

                    <input
                        type="text"
                        class="po-pr-field"
                        value="PR-{{ $purchaseOrder->pr_id }}"
                        disabled
                    >
                </div>

            </div>

        </div>

        {{-- DETAIL PRODUK --}}
        <div class="po-card">

            <div class="po-card-header">
                <div>
                    <h3>Detail Produk</h3>
                    <p class="po-description">
                        Perbarui produk, jumlah pesanan, dan harga satuan.
                    </p>
                </div>

                <button type="button"
                        class="btn btn-primary"
                        id="add-product">
                    + Tambah Produk
                </button>
            </div>

            <div id="product-list" class="po-product-list">

                @foreach ($oldProducts as $index => $item)

                    <div class="po-product-row">

                        <div class="form-group">
                            <label>Produk</label>

                            <select
                                name="products[{{ $index }}][product_id]"
                                required
                            >
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($purchaseOrder->details as $detail)
                                    <option
                                        value="{{ $detail->product_id }}"
                                        @selected(($item['product_id'] ?? '') == $detail->product_id)
                                    >
                                        {{ $detail->product->product_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Pesanan</label>

                            <input
                                type="number"
                                name="products[{{ $index }}][ordered_quantity]"
                                min="1"
                                value="{{ $item['ordered_quantity'] ?? 1 }}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Harga Satuan (Rp)</label>

                            <input
                                type="number"
                                name="products[{{ $index }}][unit_price]"
                                min="0"
                                step="0.01"
                                value="{{ $item['unit_price'] ?? 0 }}"
                                required
                            >
                        </div>

                        <button
                            type="button"
                            class="po-remove-btn remove-product"
                        >
                            Hapus
                        </button>

                    </div>

                @endforeach

            </div>

            <p class="po-description" style="margin-top: 16px;">
                Produk yang tersedia mengikuti detail Purchase Order
                yang sedang diedit.
            </p>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="po-card">

            <div class="po-form-footer">

                <a href="{{ route('purchase-orders.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

            </div>

        </div>

    </form>

</div>

{{-- TEMPLATE PRODUK BARU --}}
<template id="product-template">

    <div class="po-product-row">

        <div class="form-group">
            <label>Produk</label>

            <select name="products[__INDEX__][product_id]" required>
                <option value="">-- Pilih Produk --</option>

                @foreach ($purchaseOrder->details as $detail)
                    <option value="{{ $detail->product_id }}">
                        {{ $detail->product->product_name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Pesanan</label>

            <input
                type="number"
                name="products[__INDEX__][ordered_quantity]"
                min="1"
                value="1"
                required
            >
        </div>

        <div class="form-group">
            <label>Harga Satuan (Rp)</label>

            <input
                type="number"
                name="products[__INDEX__][unit_price]"
                min="0"
                step="0.01"
                value="0"
                required
            >
        </div>

        <button
            type="button"
            class="po-remove-btn remove-product"
        >
            Hapus
        </button>

    </div>

</template>

<script>
    let productIndex = {{ count($oldProducts) }};

    const productList = document.getElementById('product-list');
    const productTemplate = document.getElementById('product-template');
    const addProductButton = document.getElementById('add-product');

    // Menambahkan baris produk
    addProductButton.addEventListener('click', function () {

        const html = productTemplate.innerHTML.replaceAll(
            '__INDEX__',
            productIndex
        );

        productList.insertAdjacentHTML('beforeend', html);

        productIndex++;
    });

    // Menghapus baris produk
    productList.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-product');

        if (!removeButton) {
            return;
        }

        const rows = productList.querySelectorAll('.po-product-row');

        if (rows.length > 1) {
            removeButton.closest('.po-product-row').remove();
        } else {
            alert('Minimal harus ada satu produk dalam Purchase Order.');
        }
    });
</script>

@endsection

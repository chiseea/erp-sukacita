
@extends('layouts.app')

@section('title', 'Edit Purchase Request - Sukacita ERP')
@section('page-heading', 'Edit Purchase Request')

@section('content')

<style>
    .pr-form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .pr-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }

    .pr-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .pr-card-header h3 {
        margin: 0;
        font-size: 18px;
        color: #1e293b;
    }

    .pr-description {
        color: #64748b;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .pr-form .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .pr-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .pr-form input,
    .pr-form select {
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

    .pr-form input:focus,
    .pr-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .pr-date-group {
        max-width: 420px;
    }

    .pr-product-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .pr-product-row {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(150px, 1fr) auto;
        align-items: end;
        gap: 16px;
        padding: 18px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .pr-remove-btn {
        min-height: 43px;
        padding: 0 16px;
        border: none;
        border-radius: 7px;
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 600;
        cursor: pointer;
    }

    .pr-remove-btn:hover {
        background: #fecaca;
    }

    .pr-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pr-form-footer .btn {
        min-height: 42px;
        padding: 10px 18px;
    }

    .pr-error-list {
        margin: 10px 0 0;
        padding-left: 20px;
    }

    @media (max-width: 700px) {
        .pr-card {
            padding: 17px;
        }

        .pr-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .pr-product-row {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .pr-remove-btn {
            width: 100%;
        }

        .pr-date-group {
            max-width: none;
        }

        .pr-form-footer {
            flex-direction: column;
        }

        .pr-form-footer .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="content">

    {{-- HEADER --}}
    <div class="content-header">
        <div>
            <h3>Edit Purchase Request</h3>
            <p style="color: #64748b; margin-top: 7px;">
                Perbarui informasi dan detail produk PR-{{ $purchaseRequest->pr_id }}.
            </p>
        </div>

        <a href="{{ route('purchase-requests.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="pr-error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $oldProducts = old('products',
            $purchaseRequest->details->map(function ($detail) {
                return [
                    'product_id' => $detail->product_id,
                    'requested_quantity' => $detail->requested_quantity,
                ];
            })->values()->all()
        );

        if (empty($oldProducts)) {
            $oldProducts = [
                ['product_id' => '', 'requested_quantity' => 1]
            ];
        }
    @endphp

    <form action="{{ route('purchase-requests.update', $purchaseRequest->pr_id) }}"
          method="POST"
          class="pr-form">

        @csrf
        @method('PUT')

        {{-- INFORMASI PURCHASE REQUEST --}}
        <div class="pr-card">

            <div class="pr-card-header">
                <div>
                    <h3>Informasi Purchase Request</h3>
                    <p class="pr-description">
                        Perbarui tanggal dokumen Purchase Request.
                    </p>
                </div>
            </div>

            <div class="form-group pr-date-group">
                <label for="pr_date">Tanggal Purchase Request</label>

                <input
                    type="date"
                    id="pr_date"
                    name="pr_date"
                    value="{{ old('pr_date', $purchaseRequest->pr_date) }}"
                    required
                >
            </div>

        </div>

        {{-- DETAIL PRODUK --}}
        <div class="pr-card">

            <div class="pr-card-header">
                <div>
                    <h3>Detail Produk</h3>
                    <p class="pr-description">
                        Perbarui produk dan jumlah permintaan pembelian.
                    </p>
                </div>

                <button type="button"
                        class="btn btn-primary"
                        id="add-product">
                    + Tambah Produk
                </button>
            </div>

            <div id="product-list" class="pr-product-list">

                @foreach ($oldProducts as $index => $oldProduct)

                    <div class="pr-product-row">

                        <div class="form-group">
                            <label>Produk</label>

                            <select
                                name="products[{{ $index }}][product_id]"
                                required
                            >
                                <option value="">-- Pilih Produk --</option>

                                @foreach ($products as $product)
                                    <option
                                        value="{{ $product->product_id }}"
                                        @selected(($oldProduct['product_id'] ?? '') == $product->product_id)
                                    >
                                        {{ $product->product_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Permintaan</label>

                            <input
                                type="number"
                                name="products[{{ $index }}][requested_quantity]"
                                min="1"
                                value="{{ $oldProduct['requested_quantity'] ?? 1 }}"
                                required
                            >
                        </div>

                        <button
                            type="button"
                            class="pr-remove-btn remove-product"
                        >
                            Hapus
                        </button>

                    </div>

                @endforeach

            </div>

            <p class="pr-description" style="margin-top: 16px;">
                Tambahkan produk apabila terdapat perubahan kebutuhan pembelian.
            </p>

        </div>

        {{-- TOMBOL AKSI --}}
        <div class="pr-card">

            <div class="pr-form-footer">

                <a href="{{ route('purchase-requests.index') }}"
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

    <div class="pr-product-row">

        <div class="form-group">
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

        <div class="form-group">
            <label>Jumlah Permintaan</label>

            <input
                type="number"
                name="products[__INDEX__][requested_quantity]"
                min="1"
                value="1"
                required
            >
        </div>

        <button
            type="button"
            class="pr-remove-btn remove-product"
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

        const rows = productList.querySelectorAll('.pr-product-row');

        if (rows.length > 1) {
            removeButton.closest('.pr-product-row').remove();
        } else {
            alert('Minimal harus ada satu produk dalam Purchase Request.');
        }
    });
</script>

@endsection

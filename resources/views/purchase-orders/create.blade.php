
@extends('layouts.app')

@section('title', 'Tambah Purchase Order - Sukacita ERP')
@section('page-heading', 'Tambah Purchase Order')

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

    .po-empty-state {
        padding: 24px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #9a3412;
        border-radius: 9px;
        font-size: 14px;
    }

    .po-empty-state strong {
        display: block;
        margin-bottom: 5px;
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
            <h3>Tambah Purchase Order</h3>
            <p style="color: #64748b; margin-top: 7px;">
                Buat pesanan barang berdasarkan Purchase Request yang telah disetujui.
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

    @if ($purchaseRequests->isEmpty())

        <div class="po-empty-state">
            <strong>Purchase Request Belum Tersedia</strong>
            Tidak ada Purchase Request berstatus Approved yang tersedia
            untuk dibuatkan Purchase Order.
        </div>

    @else

        @php
            $formProducts = old('products', [
                [
                    'product_id' => '',
                    'ordered_quantity' => 1,
                    'unit_price' => 0
                ]
            ]);
        @endphp

        <form action="{{ route('purchase-orders.store') }}"
              method="POST"
              class="po-form">

            @csrf

            {{-- INFORMASI PURCHASE ORDER --}}
            <div class="po-card">

                <div class="po-card-header">
                    <div>
                        <h3>Informasi Purchase Order</h3>
                        <p class="po-description">
                            Lengkapi tanggal, supplier, dan Purchase Request.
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
                            value="{{ old('po_date', date('Y-m-d')) }}"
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
                                    @selected(old('supplier_id') == $supplier->supplier_id)
                                >
                                    {{ $supplier->supplier_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pr_id">Purchase Request</label>

                        <select name="pr_id" id="pr_id" required>
                            <option value="">-- Pilih PR yang Disetujui --</option>

                            @foreach ($purchaseRequests as $pr)
                                <option
                                    value="{{ $pr->pr_id }}"
                                    @selected(old('pr_id') == $pr->pr_id)
                                >
                                    PR-{{ $pr->pr_id }} ({{ $pr->pr_date }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

            </div>

            {{-- DETAIL PRODUK --}}
            <div class="po-card">

                <div class="po-card-header">
                    <div>
                        <h3>Detail Produk</h3>
                        <p class="po-description">
                            Pilih produk berdasarkan PR, tentukan jumlah pesanan,
                            dan masukkan harga satuan.
                        </p>
                    </div>

                    <button type="button"
                            class="btn btn-primary"
                            id="add-product">
                        + Tambah Produk
                    </button>
                </div>

                <div id="product-list" class="po-product-list">

                    @foreach ($formProducts as $index => $item)

                        <div class="po-product-row">

                            <div class="form-group">
                                <label>Produk</label>

                                <select
                                    name="products[{{ $index }}][product_id]"
                                    class="product-select"
                                    required
                                >
                                    <option value="">
                                        -- Pilih PR terlebih dahulu --
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Jumlah Pesanan</label>

                                <input
                                    type="number"
                                    name="products[{{ $index }}][ordered_quantity]"
                                    class="quantity-input"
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
                    Jumlah pesanan mengikuti batas permintaan produk pada
                    Purchase Request yang dipilih.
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
                        Simpan Purchase Order
                    </button>

                </div>

            </div>

        </form>

    @endif

</div>

{{-- TEMPLATE PRODUK --}}
<template id="product-template">

    <div class="po-product-row">

        <div class="form-group">
            <label>Produk</label>

            <select
                name="products[__INDEX__][product_id]"
                class="product-select"
                required
            >
                <option value="">-- Pilih PR terlebih dahulu --</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Pesanan</label>

            <input
                type="number"
                name="products[__INDEX__][ordered_quantity]"
                class="quantity-input"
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
    const prProducts = @json($prProductMap);

    const prSelect = document.getElementById('pr_id');
    const productList = document.getElementById('product-list');
    const addProductButton = document.getElementById('add-product');
    const productTemplate = document.getElementById('product-template');

    let productIndex = {{ count($formProducts ?? []) }};

    function getSelectedPrProducts() {
        if (!prSelect || !prSelect.value) {
            return [];
        }

        return prProducts[prSelect.value] || [];
    }

    function updateProductOptions(row, selectedProductId = '') {
        const productSelect = row.querySelector('.product-select');
        const products = getSelectedPrProducts();

        productSelect.innerHTML = '';

        const placeholder = document.createElement('option');

        placeholder.value = '';
        placeholder.textContent = products.length
            ? '-- Pilih Produk --'
            : '-- Pilih PR terlebih dahulu --';

        productSelect.appendChild(placeholder);

        products.forEach(product => {
            const option = document.createElement('option');

            option.value = product.product_id;

            option.textContent =
                product.product_name +
                ' (Diminta: ' + product.requested_quantity + ')';

            option.dataset.maxQuantity = product.requested_quantity;

            if (String(product.product_id) === String(selectedProductId)) {
                option.selected = true;
            }

            productSelect.appendChild(option);
        });

        updateQuantityLimit(row, false);
    }

    function updateQuantityLimit(row, setDefault = false) {
        const productSelect = row.querySelector('.product-select');
        const quantityInput = row.querySelector('.quantity-input');

        const selectedOption = productSelect.options[
            productSelect.selectedIndex
        ];

        if (!selectedOption || !selectedOption.dataset.maxQuantity) {
            quantityInput.removeAttribute('max');
            return;
        }

        const maxQuantity = parseInt(selectedOption.dataset.maxQuantity);

        quantityInput.max = maxQuantity;

        if (setDefault) {
            quantityInput.value = maxQuantity;
        } else if (parseInt(quantityInput.value) > maxQuantity) {
            quantityInput.value = maxQuantity;
        }
    }

    if (prSelect && productList) {

        // Memperbarui produk ketika PR berubah
        prSelect.addEventListener('change', function () {
            document.querySelectorAll('.po-product-row').forEach(row => {
                updateProductOptions(row);
            });
        });

        // Memperbarui batas jumlah ketika produk dipilih
        productList.addEventListener('change', function (event) {
            if (event.target.classList.contains('product-select')) {
                updateQuantityLimit(
                    event.target.closest('.po-product-row'),
                    true
                );
            }
        });

        // Menambahkan produk
        addProductButton.addEventListener('click', function () {

            if (!prSelect.value) {
                alert('Pilih Purchase Request terlebih dahulu.');
                return;
            }

            const html = productTemplate.innerHTML.replaceAll(
                '__INDEX__',
                productIndex
            );

            productList.insertAdjacentHTML('beforeend', html);

            const newRow = productList.lastElementChild;

            updateProductOptions(newRow);

            productIndex++;
        });

        // Menghapus produk
        productList.addEventListener('click', function (event) {

            const removeButton = event.target.closest('.remove-product');

            if (!removeButton) {
                return;
            }

            const rows = productList.querySelectorAll('.po-product-row');

            if (rows.length > 1) {
                removeButton.closest('.po-product-row').remove();
            } else {
                alert('Minimal harus ada satu produk.');
            }
        });

        // Memuat kembali data produk lama setelah validasi gagal
        const oldProducts = @json($formProducts ?? []);

        if (prSelect.value) {
            document.querySelectorAll('.po-product-row').forEach((row, index) => {

                const oldProductId = oldProducts[index]?.product_id || '';

                updateProductOptions(row, oldProductId);
            });
        }
    }
</script>

@endsection


@extends('layouts.app')

@section('title', 'Tambah Sales Order - Sukacita ERP')
@section('page-heading', 'Tambah Sales Order')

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

    .so-header {
        margin-bottom: 20px;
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
        color: white;
    }

    .so-btn-primary:hover {
        background: #1d4ed8;
        color: white;
    }

    .so-btn-secondary {
        background: #64748b;
        color: white;
    }

    .so-btn-secondary:hover {
        background: #475569;
        color: white;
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
        margin: 0;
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

<div class="content so-page">

    {{-- Header --}}
    <div class="so-header">
        <div>
            <h3>Form Tambah Sales Order</h3>
            <p class="so-description">
                Catat pesanan pelanggan dan produk yang dipesan.
            </p>
        </div>

        <a href="{{ route('sales-orders.index') }}"
           class="so-btn so-btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Error Validasi --}}
    @if($errors->any())
        <div class="so-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sales-orders.store') }}" method="POST">
        @csrf

        {{-- Informasi Pesanan --}}
        <div class="so-card">
            <div class="so-section-header">
                <div>
                    <h3>Informasi Pesanan</h3>
                    <p class="so-description">
                        Tentukan tanggal pesanan dan pelanggan.
                    </p>
                </div>
            </div>

            <div class="so-grid">

                <div class="so-field">
                    <label for="order_date">Tanggal Pesanan</label>
                    <input
                        type="date"
                        id="order_date"
                        name="order_date"
                        value="{{ old('order_date', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="so-field">
                    <label for="customer_id">Pelanggan</label>
                    <select id="customer_id" name="customer_id" required>
                        <option value="">-- Pilih Pelanggan --</option>

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->customer_id }}"
                                {{ old('customer_id') == $customer->customer_id ? 'selected' : '' }}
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
                        Pilih produk, masukkan jumlah, dan harga satuan.
                    </p>
                </div>

                <button type="button" id="add-product"
                        class="so-btn so-btn-add">
                    + Tambah Produk
                </button>
            </div>

            <div id="product-container" class="product-list">

                @foreach(old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']]) as $i => $item)

                    <div class="product-row">

                        <div class="product-number">
                            Produk {{ $i + 1 }}
                        </div>

                        <div class="so-field">
                            <label>Produk</label>
                            <select name="products[{{ $i }}][product_id]" required>
                                <option value="">-- Pilih Produk --</option>

                                @foreach($products as $product)
                                    <option
                                        value="{{ $product->product_id }}"
                                        {{ ($item['product_id'] ?? '') == $product->product_id ? 'selected' : '' }}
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
                                name="products[{{ $i }}][quantity]"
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
                                name="products[{{ $i }}][unit_price]"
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
                Pastikan produk, jumlah, dan harga satuan sudah sesuai dengan pesanan pelanggan.
            </p>

        </div>

        {{-- Tombol Simpan --}}
        <div class="so-card so-footer">
            <div class="so-actions">

                <a href="{{ route('sales-orders.index') }}"
                   class="so-btn so-btn-secondary">
                    Batal
                </a>

                <button type="submit" class="so-btn so-btn-primary">
                    Simpan Sales Order
                </button>

            </div>
        </div>

    </form>
</div>

{{-- Template pilihan produk untuk baris baru --}}
<template id="product-options">
    <option value="">-- Pilih Produk --</option>
    @foreach($products as $product)
        <option value="{{ $product->product_id }}">
            {{ $product->product_name }}
        </option>
    @endforeach
</template>

<script>
let productIndex = {{ count(old('products', [['product_id' => '', 'quantity' => 1, 'unit_price' => '']])) }};

const container = document.getElementById('product-container');
const addButton = document.getElementById('add-product');
const productOptions = document.getElementById('product-options').innerHTML;

// Tambah baris produk
addButton.addEventListener('click', function () {

    const row = document.createElement('div');
    row.classList.add('product-row');

    row.innerHTML = `
        <div class="product-number">
            Produk ${productIndex + 1}
        </div>

        <div class="so-field">
            <label>Produk</label>
            <select name="products[${productIndex}][product_id]" required>
                ${productOptions}
            </select>
        </div>

        <div class="so-field">
            <label>Jumlah</label>
            <input
                type="number"
                name="products[${productIndex}][quantity]"
                min="1"
                placeholder="Jumlah"
                required
            >
        </div>

        <div class="so-field">
            <label>Harga Satuan (Rp)</label>
            <input
                type="number"
                name="products[${productIndex}][unit_price]"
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
    `;

    container.appendChild(row);
    productIndex++;

    updateProductNumbers();
});

// Hapus baris produk
container.addEventListener('click', function (e) {

    const removeButton = e.target.closest('.remove-product');

    if (!removeButton) return;

    const rows = container.querySelectorAll('.product-row');

    if (rows.length > 1) {
        removeButton.closest('.product-row').remove();
        updateProductNumbers();
    } else {
        alert('Minimal harus ada satu produk.');
    }
});

// Perbarui nomor urut produk
function updateProductNumbers() {

    const rows = container.querySelectorAll('.product-row');

    rows.forEach((row, index) => {
        const number = row.querySelector('.product-number');
        number.textContent = `Produk ${index + 1}`;
    });
}

updateProductNumbers();
</script>

@endsection

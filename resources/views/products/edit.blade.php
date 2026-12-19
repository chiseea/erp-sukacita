
@extends('layouts.app')

@section('title', 'Edit Produk - Sukacita ERP')
@section('page-heading', 'Edit Produk')

@section('content')

<style>
    .product-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .product-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-header-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 20px;
        flex-shrink: 0;
    }

    .product-header-info h3 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .product-header-info p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .product-back {
        display: inline-block;
        padding: 10px 16px;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        background: #fff;
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .product-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .product-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .04);
    }

    .product-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .product-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .product-card-body {
        padding: 20px;
    }

    .product-form-group {
        margin-bottom: 20px;
    }

    .product-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .product-form-group input,
    .product-form-group select {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #172554;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
        transition: .2s;
    }

    .product-form-group input:focus,
    .product-form-group select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .product-form-group input::placeholder {
        color: #94a3b8;
    }

    .product-form-help {
        display: block;
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
    }

    .product-form-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
    }

    .product-btn-save {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 17px;
        border: none;
        border-radius: 9px;
        background: #2563eb;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 3px 7px rgba(37, 99, 235, .15);
        transition: .2s;
    }

    .product-btn-save:hover {
        background: #1d4ed8;
    }

    .product-btn-cancel {
        display: inline-block;
        padding: 10px 17px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
    }

    .product-btn-cancel:hover {
        background: #f8fafc;
        color: #1e40af;
    }

    .product-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .product-header {
            align-items: flex-start;
        }

        .product-card-body {
            padding: 16px;
        }

        .product-form-actions {
            flex-wrap: wrap;
        }
    }
</style>

<div class="product-header">
    <div class="product-header-info">
        <div class="product-header-icon">✎</div>
        <div>
            <h3>Edit Data Produk</h3>
            <p>Perbarui informasi produk yang tersimpan.</p>
        </div>
    </div>

    <a href="{{ route('products.index') }}" class="product-back">
        ← Kembali
    </a>
</div>

@if($errors->any())
    <div class="product-alert">
        <strong>Terjadi kesalahan:</strong>
        <ul style="padding-left: 20px; margin: 8px 0 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="product-card">

    <div class="product-card-header">
        <h4>Informasi Produk</h4>
        <p>Perbarui informasi produk berikut.</p>
    </div>

    <div class="product-card-body">

        <form action="{{ route('products.update', $product->product_id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="product-form-group">
                <label>Nama Produk</label>
                <input
                    type="text"
                    name="product_name"
                    value="{{ old('product_name', $product->product_name) }}"
                    required
                >
            </div>

            <div class="product-form-group">
                <label>Kategori</label>
                <input
                    type="text"
                    name="category"
                    value="{{ old('category', $product->category) }}"
                    placeholder="Contoh: Essential Oil"
                >
            </div>

            <div class="product-form-group">
                <label>Variasi</label>
                <input
                    type="text"
                    name="variation"
                    value="{{ old('variation', $product->variation) }}"
                    placeholder="Contoh: Lavender"
                >
            </div>

            <div class="product-form-group">
                <label>Ukuran</label>
                <input
                    type="text"
                    name="size"
                    value="{{ old('size', $product->size) }}"
                    placeholder="Contoh: 10ml"
                >
            </div>

            <div class="product-form-group">
                <label>Harga Produk (Rp)</label>
                <input
                    type="number"
                    name="price"
                    value="{{ old('price', $product->price) }}"
                    min="0"
                    step="0.01"
                    required
                >
            </div>

            <div class="product-form-group">
                <label>Metode Pengeluaran Stok</label>
                <select name="stock_removal_method" required>
                    <option value="FIFO"
                        {{ old('stock_removal_method', $product->stock_removal_method) == 'FIFO' ? 'selected' : '' }}>
                        FIFO (First In, First Out)
                    </option>

                    <option value="FEFO"
                        {{ old('stock_removal_method', $product->stock_removal_method) == 'FEFO' ? 'selected' : '' }}>
                        FEFO (First Expired, First Out)
                    </option>
                </select>

                <small class="product-form-help">
                    Pilih metode yang digunakan untuk pengeluaran stok produk.
                </small>
            </div>

            <div class="product-form-actions">
                <button type="submit" class="product-btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('products.index') }}" class="product-btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

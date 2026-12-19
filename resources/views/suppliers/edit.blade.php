
@extends('layouts.app')

@section('title', 'Edit Supplier - Sukacita ERP')
@section('page-heading', 'Edit Supplier')

@section('content')

<style>
    .supplier-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .supplier-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .supplier-header-icon {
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

    .supplier-header-info h3 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .supplier-header-info p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .supplier-back {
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

    .supplier-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .supplier-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .04);
    }

    .supplier-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .supplier-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .supplier-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .supplier-card-body {
        padding: 20px;
    }

    .supplier-form-group {
        margin-bottom: 20px;
    }

    .supplier-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .supplier-form-group input {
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

    .supplier-form-group input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .supplier-form-group input::placeholder {
        color: #94a3b8;
    }

    .supplier-form-help {
        display: block;
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
    }

    .supplier-form-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
    }

    .supplier-btn-save {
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

    .supplier-btn-save:hover {
        background: #1d4ed8;
    }

    .supplier-btn-cancel {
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

    .supplier-btn-cancel:hover {
        background: #f8fafc;
        color: #1e40af;
    }

    .supplier-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 13px;
    }

    @media (max-width: 600px) {
        .supplier-header {
            align-items: flex-start;
        }

        .supplier-card-body {
            padding: 16px;
        }

        .supplier-form-actions {
            flex-wrap: wrap;
        }
    }
</style>

<div class="supplier-header">
    <div class="supplier-header-info">
        <div class="supplier-header-icon">✎</div>
        <div>
            <h3>Edit Data Supplier</h3>
            <p>Perbarui informasi supplier yang tersimpan.</p>
        </div>
    </div>

    <a href="{{ route('suppliers.index') }}" class="supplier-back">
        ← Kembali
    </a>
</div>

@if($errors->any())
    <div class="supplier-alert">
        <strong>Terjadi kesalahan:</strong>
        <ul style="padding-left: 20px; margin: 8px 0 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="supplier-card">

    <div class="supplier-card-header">
        <h4>Informasi Supplier</h4>
        <p>Perbarui informasi supplier berikut.</p>
    </div>

    <div class="supplier-card-body">

        <form action="{{ route('suppliers.update', $supplier->supplier_id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="supplier-form-group">
                <label>Nama Supplier</label>
                <input
                    type="text"
                    name="supplier_name"
                    value="{{ old('supplier_name', $supplier->supplier_name) }}"
                    required
                >
            </div>

            <div class="supplier-form-group">
                <label>Kontak</label>
                <input
                    type="text"
                    name="contact"
                    value="{{ old('contact', $supplier->contact) }}"
                    placeholder="Masukkan nomor telepon atau email"
                >
                <small class="supplier-form-help">
                    Kontak dapat berupa nomor telepon atau alamat email.
                </small>
            </div>

            <div class="supplier-form-actions">
                <button type="submit" class="supplier-btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('suppliers.index') }}" class="supplier-btn-cancel">
                    Batal
                </a>
            </div>

        </form>

    </div>
</div>

@endsection

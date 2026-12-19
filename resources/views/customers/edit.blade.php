
@extends('layouts.app')

@section('title', 'Edit Customer - Sukacita ERP')
@section('page-heading', 'Edit Customer')

@section('content')

<style>
    .customer-edit-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .customer-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .customer-edit-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .customer-edit-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 22px;
        font-weight: 700;
    }

    .customer-edit-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .customer-edit-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* BACK BUTTON */
    .customer-edit-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 17px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #fff;
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .customer-edit-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    /* FORM CARD */
    .customer-edit-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(37, 99, 235, .06);
    }

    .customer-edit-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .customer-edit-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .customer-edit-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .customer-edit-body {
        padding: 22px;
    }

    .customer-edit-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .customer-edit-group label {
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .customer-edit-group input {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #172554;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .customer-edit-group input::placeholder {
        color: #94a3b8;
    }

    .customer-edit-group input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .customer-edit-hint {
        color: #94a3b8;
        font-size: 11px;
    }

    /* ALERT */
    .customer-edit-alert {
        padding: 14px 17px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
    }

    .customer-edit-alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .customer-edit-alert li + li {
        margin-top: 4px;
    }

    /* ACTIONS */
    .customer-edit-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .customer-edit-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 9px 18px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .22);
        transition: all .2s ease;
    }

    .customer-edit-submit:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 7px 17px rgba(37, 99, 235, .30);
        transform: translateY(-1px);
    }

    .customer-edit-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 18px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .customer-edit-cancel:hover {
        background: #f1f5f9;
        color: #334155;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .customer-edit-header {
            align-items: flex-start;
        }

        .customer-edit-back {
            width: 100%;
        }

        .customer-edit-body {
            padding: 17px;
        }

        .customer-edit-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .customer-edit-submit,
        .customer-edit-cancel {
            width: 100%;
        }
    }
</style>

<div class="customer-edit-page">

    {{-- HEADER --}}
    <div class="customer-edit-header">

        <div class="customer-edit-heading">
            <div class="customer-edit-icon">✎</div>

            <div>
                <h3>Edit Data Customer</h3>
                <p>Perbarui informasi customer perusahaan.</p>
            </div>
        </div>

        <a href="{{ route('customers.index') }}" class="customer-edit-back">
            ← Kembali
        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="customer-edit-alert">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="customer-edit-card">

        <div class="customer-edit-card-header">
            <h4>Informasi Customer</h4>
            <p>Perbarui informasi customer yang sudah terdaftar.</p>
        </div>

        <form action="{{ route('customers.update', $customer->customer_id) }}"
              method="POST"
              class="customer-edit-body">

            @csrf
            @method('PUT')

            <div class="customer-edit-group">
                <label for="customer_name">Nama Customer</label>

                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    value="{{ old('customer_name', $customer->customer_name) }}"
                    placeholder="Masukkan nama customer"
                    required
                >
            </div>

            <div class="customer-edit-group">
                <label for="contact">Kontak</label>

                <input
                    type="text"
                    id="contact"
                    name="contact"
                    value="{{ old('contact', $customer->contact) }}"
                    placeholder="Masukkan nomor telepon atau email"
                >

                <span class="customer-edit-hint">
                    Kontak dapat berupa nomor telepon atau alamat email.
                </span>
            </div>

            <div class="customer-edit-actions">

                <button type="submit" class="customer-edit-submit">
                    <span>✓</span>
                    <span>Simpan Perubahan</span>
                </button>

                <a href="{{ route('customers.index') }}"
                   class="customer-edit-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

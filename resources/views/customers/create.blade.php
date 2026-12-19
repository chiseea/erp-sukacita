
@extends('layouts.app')

@section('title', 'Tambah Customer - Sukacita ERP')
@section('page-heading', 'Tambah Customer')

@section('content')

<style>
    .customer-form-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    .customer-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .customer-form-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .customer-form-icon {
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

    .customer-form-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .customer-form-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .customer-form-back {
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

    .customer-form-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    .customer-form-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(37, 99, 235, .06);
    }

    .customer-form-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .customer-form-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .customer-form-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .customer-form-body {
        padding: 22px;
    }

    .customer-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }

    .customer-form-group label {
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .customer-form-group input {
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

    .customer-form-group input::placeholder {
        color: #94a3b8;
    }

    .customer-form-group input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .customer-form-hint {
        color: #94a3b8;
        font-size: 11px;
    }

    .customer-form-alert {
        padding: 14px 17px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
    }

    .customer-form-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .customer-form-alert li + li {
        margin-top: 4px;
    }

    .customer-form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .customer-form-submit {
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

    .customer-form-submit:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 7px 17px rgba(37, 99, 235, .30);
        transform: translateY(-1px);
    }

    .customer-form-cancel {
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

    .customer-form-cancel:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 768px) {
        .customer-form-header {
            align-items: flex-start;
        }

        .customer-form-back {
            width: 100%;
        }

        .customer-form-body {
            padding: 17px;
        }

        .customer-form-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .customer-form-submit,
        .customer-form-cancel {
            width: 100%;
        }
    }
</style>

<div class="customer-form-page">

    {{-- HEADER --}}
    <div class="customer-form-header">

        <div class="customer-form-heading">
            <div class="customer-form-icon">♙</div>

            <div>
                <h3>Tambah Customer Baru</h3>
                <p>Masukkan informasi customer perusahaan.</p>
            </div>
        </div>

        <a href="{{ route('customers.index') }}" class="customer-form-back">
            ← Kembali
        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="customer-form-alert">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="customer-form-card">

        <div class="customer-form-card-header">
            <h4>Informasi Customer</h4>
            <p>Lengkapi informasi berikut untuk menambahkan customer baru.</p>
        </div>

        <form action="{{ route('customers.store') }}"
              method="POST"
              class="customer-form-body">

            @csrf

            <div class="customer-form-group">
                <label for="customer_name">Nama Customer</label>

                <input
                    type="text"
                    id="customer_name"
                    name="customer_name"
                    value="{{ old('customer_name') }}"
                    placeholder="Masukkan nama customer"
                    required
                >
            </div>

            <div class="customer-form-group">
                <label for="contact">Kontak</label>

                <input
                    type="text"
                    id="contact"
                    name="contact"
                    value="{{ old('contact') }}"
                    placeholder="Masukkan nomor telepon atau email"
                >

                <span class="customer-form-hint">
                    Kontak dapat berupa nomor telepon atau alamat email.
                </span>
            </div>

            <div class="customer-form-actions">

                <button type="submit" class="customer-form-submit">
                    <span>+</span>
                    <span>Simpan Customer</span>
                </button>

                <a href="{{ route('customers.index') }}"
                   class="customer-form-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

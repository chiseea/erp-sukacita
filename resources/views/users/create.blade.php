
@extends('layouts.app')

@section('title', 'Tambah Pengguna')
@section('page-heading', 'Tambah Pengguna')

@section('content')

<style>
    .user-create-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .user-create-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .user-create-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-create-heading-icon {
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

    .user-create-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .user-create-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* BACK BUTTON */
    .user-create-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 9px 17px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #ffffff;
        color: #2563eb;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .user-create-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    /* FORM CARD */
    .user-create-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(37, 99, 235, .06);
    }

    .user-create-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .user-create-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .user-create-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .user-create-form {
        padding: 22px;
    }

    .user-create-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .user-create-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .user-create-form-group.full-width {
        grid-column: 1 / -1;
    }

    .user-create-form-group label {
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .user-create-form-group input,
    .user-create-form-group select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #ffffff;
        color: #172554;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .user-create-form-group input::placeholder {
        color: #94a3b8;
    }

    .user-create-form-group input:focus,
    .user-create-form-group select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .user-create-form-group select {
        cursor: pointer;
    }

    .user-create-hint {
        color: #94a3b8;
        font-size: 11px;
    }

    /* ALERT */
    .user-create-alert {
        padding: 14px 17px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
    }

    .user-create-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .user-create-alert li + li {
        margin-top: 4px;
    }

    /* FORM ACTIONS */
    .user-create-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .user-create-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 9px 18px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .22);
        transition: all .2s ease;
    }

    .user-create-submit:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 7px 17px rgba(37, 99, 235, .30);
        transform: translateY(-1px);
    }

    .user-create-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 18px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #475569;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: all .2s ease;
    }

    .user-create-cancel:hover {
        background: #f1f5f9;
        color: #334155;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .user-create-header {
            align-items: flex-start;
        }

        .user-create-back {
            width: 100%;
        }

        .user-create-form-grid {
            grid-template-columns: 1fr;
        }

        .user-create-form-group.full-width {
            grid-column: auto;
        }

        .user-create-form {
            padding: 17px;
        }

        .user-create-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .user-create-submit,
        .user-create-cancel {
            width: 100%;
        }
    }
</style>

<div class="user-create-page">

    {{-- HEADER --}}
    <div class="user-create-header">

        <div class="user-create-heading">
            <div class="user-create-heading-icon">
                ♙
            </div>

            <div>
                <h3>Tambah Pengguna Baru</h3>
                <p>Masukkan informasi akun pengguna ERP.</p>
            </div>
        </div>

        <a href="{{ route('users.index') }}" class="user-create-back">
            ← Kembali
        </a>

    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="user-create-alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="user-create-card">

        <div class="user-create-card-header">
            <h4>Informasi Pengguna</h4>
            <p>Lengkapi informasi berikut untuk membuat akun pengguna baru.</p>
        </div>

        <form action="{{ route('users.store') }}"
              method="POST"
              class="user-create-form">

            @csrf

            <div class="user-create-form-grid">

                {{-- NAMA --}}
                <div class="user-create-form-group">
                    <label for="name">Nama Pengguna</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                {{-- EMAIL --}}
                <div class="user-create-form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        required
                    >
                </div>

                {{-- PASSWORD --}}
                <div class="user-create-form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >

                    <span class="user-create-hint">
                        Password minimal terdiri dari 8 karakter.
                    </span>
                </div>

                {{-- ROLE --}}
                <div class="user-create-form-group">
                    <label for="role">Role Pengguna</label>

                    <select name="role" id="role" required>

                        <option value="">-- Pilih Role --</option>

                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="sales" {{ old('role') == 'sales' ? 'selected' : '' }}>
                            Sales
                        </option>

                        <option value="purchasing" {{ old('role') == 'purchasing' ? 'selected' : '' }}>
                            Purchasing
                        </option>

                        <option value="warehouse" {{ old('role') == 'warehouse' ? 'selected' : '' }}>
                            Warehouse
                        </option>

                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                            Manager
                        </option>

                    </select>
                </div>

                {{-- STATUS --}}
                <div class="user-create-form-group full-width">
                    <label for="is_active">Status Akun</label>

                    <select name="is_active" id="is_active" required>

                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="user-create-actions">

                <button type="submit" class="user-create-submit">
                    <span>+</span>
                    <span>Simpan Pengguna</span>
                </button>

                <a href="{{ route('users.index') }}"
                   class="user-create-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

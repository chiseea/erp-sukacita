
@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-heading', 'Edit Pengguna')

@section('content')

<style>
    .user-edit-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .user-edit-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .user-edit-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-edit-heading-icon {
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

    .user-edit-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .user-edit-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* BACK BUTTON */
    .user-edit-back {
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

    .user-edit-back:hover {
        background: #eff6ff;
        color: #1d4ed8;
        border-color: #93c5fd;
    }

    /* FORM CARD */
    .user-edit-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(37, 99, 235, .06);
    }

    .user-edit-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .user-edit-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .user-edit-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .user-edit-form {
        padding: 22px;
    }

    .user-edit-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .user-edit-form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .user-edit-form-group.full-width {
        grid-column: 1 / -1;
    }

    .user-edit-form-group label {
        color: #334155;
        font-size: 13px;
        font-weight: 650;
    }

    .user-edit-form-group input,
    .user-edit-form-group select {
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

    .user-edit-form-group input::placeholder {
        color: #94a3b8;
    }

    .user-edit-form-group input:focus,
    .user-edit-form-group select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .user-edit-form-group select {
        cursor: pointer;
    }

    .user-edit-hint {
        color: #64748b;
        font-size: 11px;
        line-height: 1.5;
    }

    /* ALERT */
    .user-edit-alert {
        padding: 14px 17px;
        border-radius: 10px;
        font-size: 12px;
    }

    .user-edit-alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .user-edit-alert li + li {
        margin-top: 4px;
    }

    .user-edit-alert-success {
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .user-edit-alert-danger {
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* FORM ACTIONS */
    .user-edit-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }

    .user-edit-submit {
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

    .user-edit-submit:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 7px 17px rgba(37, 99, 235, .30);
        transform: translateY(-1px);
    }

    .user-edit-cancel {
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

    .user-edit-cancel:hover {
        background: #f1f5f9;
        color: #334155;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .user-edit-header {
            align-items: flex-start;
        }

        .user-edit-back {
            width: 100%;
        }

        .user-edit-form-grid {
            grid-template-columns: 1fr;
        }

        .user-edit-form-group.full-width {
            grid-column: auto;
        }

        .user-edit-form {
            padding: 17px;
        }

        .user-edit-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .user-edit-submit,
        .user-edit-cancel {
            width: 100%;
        }
    }
</style>

<div class="user-edit-page">

    {{-- HEADER --}}
    <div class="user-edit-header">

        <div class="user-edit-heading">
            <div class="user-edit-heading-icon">
                ✎
            </div>

            <div>
                <h3>Edit Data Pengguna</h3>
                <p>Perbarui informasi akun pengguna ERP.</p>
            </div>
        </div>

        <a href="{{ route('users.index') }}" class="user-edit-back">
            ← Kembali
        </a>

    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="user-edit-alert user-edit-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div class="user-edit-alert user-edit-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="user-edit-alert user-edit-alert-danger">
            <strong>Terjadi kesalahan:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM CARD --}}
    <div class="user-edit-card">

        <div class="user-edit-card-header">
            <h4>Informasi Pengguna</h4>
            <p>Perbarui informasi akun pengguna sesuai kebutuhan.</p>
        </div>

        <form action="{{ route('users.update', $user->id) }}"
              method="POST"
              class="user-edit-form">

            @csrf
            @method('PUT')

            <div class="user-edit-form-grid">

                {{-- NAMA --}}
                <div class="user-edit-form-group">
                    <label for="name">Nama Pengguna</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                {{-- EMAIL --}}
                <div class="user-edit-form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="contoh@email.com"
                        required
                    >
                </div>

                {{-- PASSWORD --}}
                <div class="user-edit-form-group">
                    <label for="password">Password Baru</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Kosongkan jika tidak ingin mengubah password"
                        minlength="8"
                    >

                    <span class="user-edit-hint">
                        Password lama akan tetap digunakan jika kolom ini kosong.
                    </span>
                </div>

                {{-- ROLE --}}
                <div class="user-edit-form-group">
                    <label for="role">Role Pengguna</label>

                    <select name="role" id="role" required>

                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

                        <option value="sales" {{ old('role', $user->role) == 'sales' ? 'selected' : '' }}>
                            Sales
                        </option>

                        <option value="purchasing" {{ old('role', $user->role) == 'purchasing' ? 'selected' : '' }}>
                            Purchasing
                        </option>

                        <option value="warehouse" {{ old('role', $user->role) == 'warehouse' ? 'selected' : '' }}>
                            Warehouse
                        </option>

                        <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                            Manager
                        </option>

                    </select>
                </div>

                {{-- STATUS --}}
                <div class="user-edit-form-group full-width">
                    <label for="is_active">Status Akun</label>

                    <select name="is_active" id="is_active" required>

                        <option value="1" {{ old('is_active', $user->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('is_active', $user->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="user-edit-actions">

                <button type="submit" class="user-edit-submit">
                    <span>✓</span>
                    <span>Simpan Perubahan</span>
                </button>

                <a href="{{ route('users.index') }}"
                   class="user-edit-cancel">
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

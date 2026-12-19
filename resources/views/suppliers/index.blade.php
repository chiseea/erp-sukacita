@extends('layouts.app')

@section('title', 'Data Supplier - Sukacita ERP')
@section('page-heading', 'Data Supplier')

@section('content')

@php
    $canManage = in_array(auth()->user()->role, ['admin', 'purchasing']);

    $totalSuppliers = $suppliers->total();
    $suppliersWithContact = $suppliers->getCollection()
        ->filter(fn($supplier) => !empty($supplier->contact))
        ->count();
@endphp

<style>
    .sm-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #1e293b;
    }

    /* Header */
    .sm-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .sm-heading-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .sm-heading-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #1d4ed8;
        background: #dbeafe;
        font-size: 23px;
    }

    .sm-heading h2 {
        margin: 0;
        color: #172554;
        font-size: 23px;
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .sm-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .sm-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .25);
        transition: .2s ease;
    }

    .sm-add-btn:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        color: #fff;
        transform: translateY(-2px);
    }

    .sm-add-btn span {
        font-size: 19px;
        line-height: 12px;
    }

    /* Summary */
    .sm-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .sm-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 105px;
        padding: 20px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dce7f5;
        border-radius: 14px;
        box-shadow: 0 5px 16px rgba(30, 64, 175, .06);
    }

    .sm-stat::after {
        content: "";
        position: absolute;
        right: -20px;
        top: -30px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--soft);
        opacity: .65;
    }

    .sm-stat-icon {
        z-index: 1;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--soft);
        color: var(--accent);
        font-size: 21px;
    }

    .sm-stat-info {
        z-index: 1;
    }

    .sm-stat-info small {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 550;
        margin-bottom: 6px;
    }

    .sm-stat-info strong {
        color: #172554;
        font-size: 25px;
        font-weight: 750;
        line-height: 1;
    }

    /* Notifications */
    .sm-alert {
        padding: 14px 17px;
        border-radius: 10px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .sm-alert-success {
        color: #166534;
        background: #dcfce7;
        border-color: #86efac;
    }

    .sm-alert-danger {
        color: #991b1b;
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* Table panel */
    .sm-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dce7f5;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(30, 64, 175, .055);
    }

    .sm-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .sm-panel-title h3 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 750;
    }

    .sm-panel-title p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .sm-total-label {
        padding: 7px 12px;
        color: #1d4ed8;
        background: #dbeafe;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .sm-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .sm-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .sm-table thead {
        background: #eff6ff;
    }

    .sm-table th {
        padding: 14px 20px;
        color: #475569;
        font-size: 10px;
        font-weight: 750;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .07em;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .sm-table td {
        padding: 15px 20px;
        color: #334155;
        font-size: 12px;
        border-bottom: 1px solid #edf2f7;
        vertical-align: middle;
    }

    .sm-table tbody tr {
        transition: background .15s ease;
    }

    .sm-table tbody tr:hover {
        background: #f0f7ff;
    }

    .sm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sm-number {
        color: #64748b !important;
        font-weight: 650;
    }

    /* Supplier identity */
    .sm-identity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .sm-avatar {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: #1d4ed8;
        background: linear-gradient(135deg, #bfdbfe, #dbeafe);
        font-size: 13px;
        font-weight: 800;
    }

    .sm-identity-name {
        color: #172554;
        font-size: 12px;
        font-weight: 750;
    }

    .sm-contact {
        color: #475569;
    }

    .sm-contact-empty {
        color: #94a3b8;
        font-style: italic;
    }

    /* Actions */
    .sm-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .sm-actions form {
        margin: 0;
    }

    .sm-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        font-size: 14px;
    }

    .sm-action-edit {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .sm-action-edit:hover {
        color: #fff;
        background: #2563eb;
    }

    .sm-action-delete {
        color: #dc2626;
        background: #fee2e2;
    }

    .sm-action-delete:hover {
        color: #fff;
        background: #dc2626;
    }

    /* Empty state */
    .sm-empty {
        padding: 48px 15px !important;
        text-align: center;
    }

    .sm-empty-icon {
        display: block;
        margin-bottom: 10px;
        color: #93c5fd;
        font-size: 32px;
    }

    .sm-empty strong {
        display: block;
        color: #334155;
        font-size: 13px;
    }

    .sm-empty span {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
    }

    /* Pagination */
    .sm-pagination {
        padding: 17px 22px;
        border-top: 1px solid #e2e8f0;
    }

    .sm-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 600px) {
        .sm-heading {
            align-items: flex-start;
        }

        .sm-heading h2 {
            font-size: 19px;
        }

        .sm-add-btn {
            width: 100%;
        }

        .sm-stats {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .sm-stat {
            min-height: 85px;
            padding: 15px;
        }

        .sm-panel-header {
            padding: 17px;
        }

        .sm-pagination {
            padding: 14px;
        }
    }

        .product-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .product-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 11px;
        border: none;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .product-edit-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .product-edit-btn:hover {
        background: #bfdbfe;
        color: #1e40af;
    }

    .product-delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .product-delete-btn:hover {
        background: #fecaca;
        color: #991b1b;
    }
</style>

<div class="sm-page">

    {{-- PAGE HEADER --}}
    <div class="sm-heading">
        <div class="sm-heading-left">
            <div class="sm-heading-icon">♧</div>

            <div>
                <h2>Data Supplier</h2>
                <p>Kelola informasi pemasok dan mitra penyedia barang perusahaan.</p>
            </div>
        </div>

        @if($canManage)
            <a href="{{ route('suppliers.create') }}" class="sm-add-btn">
                <span>+</span>
                Tambah Supplier
            </a>
        @endif
    </div>

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="sm-alert sm-alert-success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="sm-alert sm-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="sm-stats">

        <div class="sm-stat" style="--accent:#2563eb; --soft:#dbeafe;">
            <div class="sm-stat-icon">♧</div>
            <div class="sm-stat-info">
                <small>Total Supplier</small>
                <strong>{{ $totalSuppliers }}</strong>
            </div>
        </div>

        <div class="sm-stat" style="--accent:#16a34a; --soft:#dcfce7;">
            <div class="sm-stat-icon">✓</div>
            <div class="sm-stat-info">
                <small>Supplier dengan Kontak</small>
                <strong>{{ $suppliersWithContact }}</strong>
            </div>
        </div>

    </div>

    {{-- SUPPLIER TABLE --}}
    <div class="sm-panel">

        <div class="sm-panel-header">
            <div class="sm-panel-title">
                <h3>Daftar Supplier</h3>
                <p>Informasi pemasok yang terdaftar dalam sistem.</p>
            </div>

            <span class="sm-total-label">
                {{ $totalSuppliers }} Supplier
            </span>
        </div>

        <div class="sm-table-wrap">
            <table class="sm-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Supplier</th>
                        <th>Kontak</th>

                        @if($canManage)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($suppliers as $supplier)
                        <tr>
                            <td class="sm-number">
                                {{ $suppliers->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="sm-identity">
                                    <div class="sm-avatar">
                                        {{ strtoupper(substr($supplier->supplier_name, 0, 1)) }}
                                    </div>

                                    <div class="sm-identity-name">
                                        {{ $supplier->supplier_name }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($supplier->contact)
                                    <span class="sm-contact">
                                        {{ $supplier->contact }}
                                    </span>
                                @else
                                    <span class="sm-contact-empty">
                                        Belum tersedia
                                    </span>
                                @endif
                            </td>

                            @if($canManage)
                                <td>
                                    <div class="sm-actions">

                                        <a href="{{ route('suppliers.edit', $supplier->supplier_id) }}"
                                           class="product-action-btn product-edit-btn"
                                           title="Edit supplier">
                                            ✎ Edit
                                        </a>

                                        <form action="{{ route('suppliers.destroy', $supplier->supplier_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="product-action-btn product-delete-btn"
                                                    title="Hapus supplier">
                                                🗑
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            @endif
                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ $canManage ? 4 : 3 }}" class="sm-empty">
                                <span class="sm-empty-icon">♧</span>
                                <strong>Belum Ada Data Supplier</strong>
                                <span>Data pemasok akan ditampilkan di sini setelah ditambahkan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suppliers->hasPages())
            <div class="sm-pagination">
                {{ $suppliers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

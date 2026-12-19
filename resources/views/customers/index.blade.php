@extends('layouts.app')

@section('title', 'Data Customer - Sukacita ERP')
@section('page-heading', 'Data Customer')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'admin';

    $totalCustomers = $customers->total();
    $customersWithContact = $customers->getCollection()
        ->filter(fn($customer) => !empty($customer->contact))
        ->count();
@endphp

<style>
    .cm-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #1e293b;
    }

    /* Header */
    .cm-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .cm-heading-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .cm-heading-icon {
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

    .cm-heading h2 {
        margin: 0;
        color: #172554;
        font-size: 23px;
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .cm-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .cm-add-btn {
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

    .cm-add-btn:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        color: #fff;
        transform: translateY(-2px);
    }

    .cm-add-btn span {
        font-size: 19px;
        line-height: 12px;
    }

    /* Summary */
    .cm-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .cm-stat {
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

    .cm-stat::after {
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

    .cm-stat-icon {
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

    .cm-stat-info {
        z-index: 1;
    }

    .cm-stat-info small {
        display: block;
        color: #64748b;
        font-size: 12px;
        font-weight: 550;
        margin-bottom: 6px;
    }

    .cm-stat-info strong {
        color: #172554;
        font-size: 25px;
        font-weight: 750;
        line-height: 1;
    }

    /* Alert */
    .cm-alert {
        padding: 14px 17px;
        border-radius: 10px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .cm-alert-success {
        color: #166534;
        background: #dcfce7;
        border-color: #86efac;
    }

    .cm-alert-danger {
        color: #991b1b;
        background: #fee2e2;
        border-color: #fca5a5;
    }

    /* Table panel */
    .cm-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dce7f5;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(30, 64, 175, .055);
    }

    .cm-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #e2e8f0;
    }

    .cm-panel-title h3 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 750;
    }

    .cm-panel-title p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .cm-total-label {
        padding: 7px 12px;
        color: #1d4ed8;
        background: #dbeafe;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .cm-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cm-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .cm-table thead {
        background: #eff6ff;
    }

    .cm-table th {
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

    .cm-table td {
        padding: 15px 20px;
        color: #334155;
        font-size: 12px;
        border-bottom: 1px solid #edf2f7;
        vertical-align: middle;
    }

    .cm-table tbody tr {
        transition: background .15s ease;
    }

    .cm-table tbody tr:hover {
        background: #f0f7ff;
    }

    .cm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .cm-number {
        color: #64748b !important;
        font-weight: 650;
    }

    /* Customer identity */
    .cm-identity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .cm-avatar {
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

    .cm-identity-name {
        color: #172554;
        font-size: 12px;
        font-weight: 750;
    }

    .cm-contact {
        color: #475569;
    }

    .cm-contact-empty {
        color: #94a3b8;
        font-style: italic;
    }

    /* Actions */
    .cm-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .cm-actions form {
        margin: 0;
    }

    .cm-action {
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

    .cm-action-edit {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .cm-action-edit:hover {
        color: #fff;
        background: #2563eb;
    }

    .cm-action-delete {
        color: #dc2626;
        background: #fee2e2;
    }

    .cm-action-delete:hover {
        color: #fff;
        background: #dc2626;
    }

    /* Empty state */
    .cm-empty {
        padding: 48px 15px !important;
        text-align: center;
    }

    .cm-empty-icon {
        display: block;
        margin-bottom: 10px;
        color: #93c5fd;
        font-size: 32px;
    }

    .cm-empty strong {
        display: block;
        color: #334155;
        font-size: 13px;
    }

    .cm-empty span {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 11px;
    }

    /* Pagination */
    .cm-pagination {
        padding: 17px 22px;
        border-top: 1px solid #e2e8f0;
    }

    .cm-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 600px) {
        .cm-heading {
            align-items: flex-start;
        }

        .cm-heading h2 {
            font-size: 19px;
        }

        .cm-add-btn {
            width: 100%;
        }

        .cm-stats {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .cm-stat {
            min-height: 85px;
            padding: 15px;
        }

        .cm-panel-header {
            padding: 17px;
        }

        .cm-pagination {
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

<div class="cm-page">

    {{-- PAGE HEADER --}}
    <div class="cm-heading">
        <div class="cm-heading-left">
            <div class="cm-heading-icon">♙</div>

            <div>
                <h2>Data Customer</h2>
                <p>Kelola informasi pelanggan perusahaan ERP Sukacita.</p>
            </div>
        </div>

        @if($isAdmin)
            <a href="{{ route('customers.create') }}" class="cm-add-btn">
                <span>+</span>
                Tambah Customer
            </a>
        @endif
    </div>

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="cm-alert cm-alert-success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="cm-alert cm-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="cm-stats">

        <div class="cm-stat" style="--accent:#2563eb; --soft:#dbeafe;">
            <div class="cm-stat-icon">♙</div>
            <div class="cm-stat-info">
                <small>Total Customer</small>
                <strong>{{ $totalCustomers }}</strong>
            </div>
        </div>

        <div class="cm-stat" style="--accent:#16a34a; --soft:#dcfce7;">
            <div class="cm-stat-icon">✓</div>
            <div class="cm-stat-info">
                <small>Customer dengan Kontak</small>
                <strong>{{ $customersWithContact }}</strong>
            </div>
        </div>

    </div>

    {{-- CUSTOMER TABLE --}}
    <div class="cm-panel">

        <div class="cm-panel-header">
            <div class="cm-panel-title">
                <h3>Daftar Customer</h3>
                <p>Informasi pelanggan yang terdaftar dalam sistem.</p>
            </div>

            <span class="cm-total-label">
                {{ $totalCustomers }} Customer
            </span>
        </div>

        <div class="cm-table-wrap">
            <table class="cm-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Customer</th>
                        <th>Kontak</th>

                        @if($isAdmin)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="cm-number">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="cm-identity">
                                    <div class="cm-avatar">
                                        {{ strtoupper(substr($customer->customer_name, 0, 1)) }}
                                    </div>

                                    <div class="cm-identity-name">
                                        {{ $customer->customer_name }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($customer->contact)
                                    <span class="cm-contact">
                                        {{ $customer->contact }}
                                    </span>
                                @else
                                    <span class="cm-contact-empty">Belum tersedia</span>
                                @endif
                            </td>

                            @if($isAdmin)
                                <td>
                                    <div class="cm-actions">

                                        <a href="{{ route('customers.edit', $customer->customer_id) }}"
                                           class="product-action-btn product-edit-btn"
                                           title="Edit customer">
                                            ✎ Edit
                                        </a>

                                        <form action="{{ route('customers.destroy', $customer->customer_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus customer ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="product-action-btn product-delete-btn"
                                                    title="Hapus customer">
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
                            <td colspan="{{ $isAdmin ? 4 : 3 }}" class="cm-empty">
                                <span class="cm-empty-icon">♙</span>
                                <strong>Belum Ada Data Customer</strong>
                                <span>Data pelanggan akan ditampilkan di sini setelah ditambahkan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="cm-pagination">
                {{ $customers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection


@extends('layouts.app')

@section('title', 'Goods Issue - Sukacita ERP')
@section('page-heading', 'Goods Issue')

@section('content')

<style>
    .gi-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 25px;
    }

    .gi-heading-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .gi-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 23px;
    }

    .gi-heading-text h3 {
        margin: 0;
        color: #172554;
        font-size: 19px;
        font-weight: 700;
    }

    .gi-heading-text p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .gi-btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        box-shadow: 0 3px 8px rgba(37, 99, 235, .16);
        transition: .2s;
    }

    .gi-btn-add:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .gi-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 9px;
        font-size: 13px;
    }

    .gi-alert-success {
        background: #dcfce7;
        border: 1px solid #bbf7d0;
        color: #15803d;
    }

    .gi-alert-danger {
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #b91c1c;
    }

    .gi-card {
        width: 100%;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(37, 99, 235, .05);
    }

    .gi-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 19px 22px;
        border-bottom: 1px solid #e2e8f0;
    }

    .gi-card-title h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .gi-card-title p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .gi-card-label {
        padding: 6px 11px;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .gi-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .gi-table {
        width: 100%;
        min-width: 1080px;
        border-collapse: collapse;
    }

    .gi-table thead {
        background: #eff6ff;
    }

    .gi-table th {
        padding: 14px 17px;
        border-bottom: 1px solid #dbeafe;
        color: #1e3a8a;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .gi-table td {
        padding: 17px;
        border-bottom: 1px solid #edf2f7;
        color: #475569;
        font-size: 13px;
        vertical-align: top;
    }

    .gi-table tbody tr {
        transition: background .2s;
    }

    .gi-table tbody tr:hover {
        background: #f8fbff;
    }

    .gi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .gi-id {
        display: inline-block;
        color: #1d4ed8;
        font-weight: 700;
        white-space: nowrap;
    }

    .gi-date {
        color: #475569;
        white-space: nowrap;
    }

    .gi-so {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gi-customer {
        color: #172554;
        font-weight: 600;
        line-height: 1.5;
    }

    .gi-detail-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        min-width: 230px;
    }

    .gi-detail-item {
        padding-bottom: 10px;
        border-bottom: 1px dashed #e2e8f0;
    }

    .gi-detail-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .gi-product-name {
        display: block;
        margin-bottom: 5px;
        color: #172554;
        font-size: 12px;
        font-weight: 700;
    }

    .gi-detail-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .gi-detail-meta span {
        display: inline-block;
        padding: 4px 7px;
        border-radius: 5px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 10px;
        font-weight: 500;
    }

    .gi-total-box {
        display: inline-flex;
        align-items: baseline;
        gap: 5px;
        padding: 7px 10px;
        border-radius: 7px;
        background: #eff6ff;
        color: #1d4ed8;
        white-space: nowrap;
    }

    .gi-total-number {
        font-size: 15px;
        font-weight: 800;
    }

    .gi-total-unit {
        font-size: 10px;
        font-weight: 600;
    }

    .gi-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gi-status-posted {
        background: #dcfce7;
        color: #15803d;
    }

    .gi-status-issued {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .gi-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .gi-status-draft {
        background: #e2e8f0;
        color: #475569;
    }

    .gi-status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .gi-status-other {
        background: #f1f5f9;
        color: #475569;
    }

    .gi-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }

    .gi-empty-icon {
        display: block;
        margin-bottom: 9px;
        color: #93c5fd;
        font-size: 28px;
    }

    .gi-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 17px 22px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 600px) {
        .gi-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .gi-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .gi-pagination {
            justify-content: center;
        }
    }
</style>

<div class="gi-page-header">

    <div class="gi-heading-left">

        <div class="gi-heading-icon">
            ▣
        </div>

        <div class="gi-heading-text">
            <h3>Daftar Goods Issue</h3>
            <p>Kelola pengeluaran barang dari gudang berdasarkan Sales Order.</p>
        </div>

    </div>

    {{-- Tambah Goods Issue hanya untuk Warehouse --}}
    @if(auth()->user()->role === 'warehouse')
        <a href="{{ route('goods-issues.create') }}" class="gi-btn-add">
            <span>+</span>
            Tambah Goods Issue
        </a>
    @endif

</div>

@if(session('success'))
    <div class="gi-alert gi-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="gi-alert gi-alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="gi-card">

    <div class="gi-card-header">

        <div class="gi-card-title">
            <h4>Data Pengeluaran Barang</h4>
            <p>Informasi transaksi pengeluaran barang dan batch yang digunakan.</p>
        </div>

        <span class="gi-card-label">
            Goods Issue
        </span>

    </div>

    <div class="gi-table-wrapper">

        <table class="gi-table">

            <thead>
                <tr>
                    <th>ID Issue</th>
                    <th>Tanggal</th>
                    <th>Sales Order</th>
                    <th>Customer</th>
                    <th>Detail Barang</th>
                    <th>Total Keluar</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($goodsIssues as $issue)

                    @php
                        $status = strtolower($issue->status);

                        $statusStyles = [
                            'posted' => 'gi-status-posted',
                            'issued' => 'gi-status-issued',
                            'pending' => 'gi-status-pending',
                            'draft' => 'gi-status-draft',
                            'cancelled' => 'gi-status-cancelled',
                        ];

                        $statusClass = $statusStyles[$status] ?? 'gi-status-other';
                    @endphp

                    <tr>

                        <td>
                            <span class="gi-id">
                                GI-{{ $issue->issue_id }}
                            </span>
                        </td>

                        <td>
                            <span class="gi-date">
                                {{ \Carbon\Carbon::parse($issue->issue_date)->format('d-m-Y') }}
                            </span>
                        </td>

                        <td>
                            <span class="gi-so">
                                SO-{{ $issue->so_id }}
                            </span>
                        </td>

                        <td>
                            <span class="gi-customer">
                                {{ $issue->salesOrder->customer->customer_name ?? '-' }}
                            </span>
                        </td>

                        <td>

                            <div class="gi-detail-list">

                                @foreach($issue->details as $detail)

                                    <div class="gi-detail-item">

                                        <span class="gi-product-name">
                                            {{ $detail->product->product_name ?? '-' }}
                                        </span>

                                        <div class="gi-detail-meta">

                                            <span>
                                                Jumlah: {{ $detail->issued_quantity }} unit
                                            </span>

                                            <span>
                                                Batch: {{ $detail->batchLot->batch_number ?? '-' }}
                                            </span>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </td>

                        <td>
                            <div class="gi-total-box">
                                <span class="gi-total-number">
                                    {{ $issue->details->sum('issued_quantity') }}
                                </span>
                                <span class="gi-total-unit">unit</span>
                            </div>
                        </td>

                        <td>
                            <span class="gi-status {{ $statusClass }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="gi-empty">
                            <span class="gi-empty-icon">▣</span>
                            Belum ada data Goods Issue.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="gi-pagination">
        {{ $goodsIssues->links() }}
    </div>

</div>

@endsection

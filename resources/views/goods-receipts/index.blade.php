
@extends('layouts.app')

@section('title', 'Data Goods Receipt - Sukacita ERP')
@section('page-heading', 'Data Goods Receipt')

@section('content')

<style>
    .gr-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .gr-page-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .gr-page-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 20px;
        flex-shrink: 0;
    }

    .gr-page-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .gr-page-heading p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .gr-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border: none;
        border-radius: 9px;
        background: #2563eb;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 3px 7px rgba(37, 99, 235, .15);
        transition: .2s;
    }

    .gr-btn-add:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .gr-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
    }

    .gr-alert-success {
        border: 1px solid #bbf7d0;
        background: #dcfce7;
        color: #15803d;
    }

    .gr-alert-danger {
        border: 1px solid #fecaca;
        background: #fee2e2;
        color: #b91c1c;
    }

    .gr-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .04);
    }

    .gr-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .gr-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .gr-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .gr-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .gr-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .gr-table thead {
        background: #eff6ff;
    }

    .gr-table th {
        padding: 14px 15px;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .gr-table td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .gr-table tbody tr:hover {
        background: #f8fbff;
    }

    .gr-table tbody tr:last-child td {
        border-bottom: none;
    }

    .gr-number {
        color: #1d4ed8;
        font-weight: 700;
        white-space: nowrap;
    }

    .gr-date {
        white-space: nowrap;
    }

    .gr-supplier {
        color: #172554;
        font-weight: 600;
    }

    .gr-quantity {
        color: #172554;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .gr-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .gr-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .gr-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 600px) {
        .gr-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .gr-pagination {
            justify-content: center;
        }
    }
</style>

<div class="gr-page-header">

    <div class="gr-page-heading">
        <div class="gr-page-icon">▣</div>

        <div>
            <h3>Daftar Goods Receipt</h3>
            <p>Kelola penerimaan barang dari supplier.</p>
        </div>
    </div>

    {{-- Tambah GR hanya untuk Warehouse --}}
    @if(auth()->user()->role === 'warehouse')
        <a href="{{ route('goods-receipts.create') }}" class="gr-btn-add">
            + Tambah GR
        </a>
    @endif

</div>

@if(session('success'))
    <div class="gr-alert gr-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="gr-alert gr-alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="gr-card">

    <div class="gr-card-header">
        <h4>Data Goods Receipt</h4>
        <p>Daftar penerimaan barang yang tercatat dalam sistem.</p>
    </div>

    <div class="gr-table-wrapper">

        <table class="gr-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID GR</th>
                    <th>Tanggal</th>
                    <th>ID PO</th>
                    <th>Supplier</th>
                    <th>Total Barang</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($goodsReceipts as $gr)
                    <tr>

                        <td>
                            {{ $goodsReceipts->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="gr-number">
                                GR-{{ $gr->receipt_id }}
                            </span>
                        </td>

                        <td>
                            <span class="gr-date">
                                {{ \Carbon\Carbon::parse($gr->receipt_date)->format('d-m-Y') }}
                            </span>
                        </td>

                        <td>
                            <span class="gr-number">
                                PO-{{ $gr->po_id }}
                            </span>
                        </td>

                        <td>
                            <span class="gr-supplier">
                                {{ $gr->purchaseOrder->supplier->supplier_name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <span class="gr-quantity">
                                {{ $gr->details->sum('received_quantity') }}
                            </span>
                        </td>

                        <td>
                            <span class="gr-status">
                                {{ $gr->status }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="gr-empty">
                            Belum ada data Goods Receipt.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="gr-pagination">
        {{ $goodsReceipts->links() }}
    </div>

</div>

@endsection

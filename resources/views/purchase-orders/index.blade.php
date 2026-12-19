
@extends('layouts.app')

@section('title', 'Data Purchase Order - Sukacita ERP')
@section('page-heading', 'Data Purchase Order')

@section('content')

<style>
    .po-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .po-page-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .po-page-icon {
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

    .po-page-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .po-page-heading p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .po-btn-add {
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

    .po-btn-add:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .po-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
    }

    .po-alert-success {
        border: 1px solid #bbf7d0;
        background: #dcfce7;
        color: #15803d;
    }

    .po-alert-danger {
        border: 1px solid #fecaca;
        background: #fee2e2;
        color: #b91c1c;
    }

    .po-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .04);
    }

    .po-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .po-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .po-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .po-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .po-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .po-table thead {
        background: #eff6ff;
    }

    .po-table th {
        padding: 14px 15px;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .po-table td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .po-table tbody tr:hover {
        background: #f8fbff;
    }

    .po-table tbody tr:last-child td {
        border-bottom: none;
    }

    .po-number {
        color: #1d4ed8;
        font-weight: 700;
        white-space: nowrap;
    }

    .po-date {
        color: #475569;
        white-space: nowrap;
    }

    .po-supplier {
        color: #172554;
        font-weight: 600;
    }

    .po-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .po-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .po-status-approved {
        background: #dcfce7;
        color: #15803d;
    }

    .po-status-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .po-status-other {
        background: #f1f5f9;
        color: #475569;
    }

    .po-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .po-btn-edit {
        display: inline-block;
        padding: 7px 12px;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s;
    }

    .po-btn-edit:hover {
        background: #bfdbfe;
        color: #1e40af;
    }

    .po-btn-delete {
        padding: 7px 12px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .po-btn-delete:hover {
        background: #fecaca;
    }

    .po-no-action {
        color: #94a3b8;
        font-size: 13px;
    }

    .po-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .po-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 600px) {
        .po-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .po-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .po-pagination {
            justify-content: center;
        }
    }
</style>

<div class="po-page-header">

    <div class="po-page-heading">
        <div class="po-page-icon">▤</div>
        <div>
            <h3>Daftar Purchase Order</h3>
            <p>Kelola pemesanan barang kepada supplier.</p>
        </div>
    </div>

    {{-- Tambah PO hanya untuk Purchasing --}}
    @if(auth()->user()->role === 'purchasing')
        <a href="{{ route('purchase-orders.create') }}" class="po-btn-add">
            + Tambah PO
        </a>
    @endif

</div>

@if(session('success'))
    <div class="po-alert po-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="po-alert po-alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="po-card">

    <div class="po-card-header">
        <div>
            <h4>Data Purchase Order</h4>
            <p>Daftar pesanan pembelian yang tercatat dalam sistem.</p>
        </div>
    </div>

    <div class="po-table-wrapper">

        <table class="po-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID PO</th>
                    <th>Tanggal</th>
                    <th>Supplier</th>
                    <th>ID PR</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($purchaseOrders as $po)
                    <tr>

                        <td>
                            {{ $purchaseOrders->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="po-number">
                                PO-{{ $po->po_id }}
                            </span>
                        </td>

                        <td>
                            <span class="po-date">
                                {{ \Carbon\Carbon::parse($po->po_date)->format('d-m-Y') }}
                            </span>
                        </td>

                        <td>
                            <span class="po-supplier">
                                {{ $po->supplier->supplier_name ?? '-' }}
                            </span>
                        </td>

                        <td>
                            PR-{{ $po->pr_id }}
                        </td>

                        <td>
                            @if($po->status === 'Pending')
                                <span class="po-status po-status-pending">
                                    Pending
                                </span>
                            @elseif($po->status === 'Approved')
                                <span class="po-status po-status-approved">
                                    Approved
                                </span>
                            @elseif($po->status === 'Rejected')
                                <span class="po-status po-status-rejected">
                                    Rejected
                                </span>
                            @else
                                <span class="po-status po-status-other">
                                    {{ $po->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="po-actions">

                                @if(auth()->user()->role === 'purchasing')

                                    {{-- EDIT PO --}}
                                    @if(
                                        in_array($po->status, ['Pending', 'Approved'])
                                        && $po->goodsReceipts->isEmpty()
                                    )
                                        <a href="{{ route('purchase-orders.edit', $po->po_id) }}"
                                           class="po-btn-edit">
                                            Edit
                                        </a>
                                    @endif

                                    {{-- HAPUS PO --}}
                                    @if(
                                        $po->status === 'Pending'
                                        && $po->goodsReceipts->isEmpty()
                                    )
                                        <form action="{{ route('purchase-orders.destroy', $po->po_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus Purchase Order ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="po-btn-delete">
                                                Hapus
                                            </button>

                                        </form>
                                    @endif

                                    {{-- JIKA TIDAK ADA AKSI --}}
                                    @if(
                                        !(
                                            in_array($po->status, ['Pending', 'Approved'])
                                            && $po->goodsReceipts->isEmpty()
                                        )
                                    )
                                        <span class="po-no-action">-</span>
                                    @endif

                                @else
                                    <span class="po-no-action">-</span>
                                @endif

                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="7" class="po-empty">
                            Belum ada data Purchase Order.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="po-pagination">
        {{ $purchaseOrders->links() }}
    </div>

</div>

@endsection

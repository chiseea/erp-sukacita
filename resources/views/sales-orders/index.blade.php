
@extends('layouts.app')

@section('title', 'Data Sales Order - Sukacita ERP')
@section('page-heading', 'Data Sales Order')

@section('content')

<style>
    .so-page {
        width: 100%;
    }

    .so-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .so-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .so-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 23px;
        flex-shrink: 0;
    }

    .so-heading-text h3 {
        margin: 0;
        color: #172554;
        font-size: 21px;
        font-weight: 700;
    }

    .so-heading-text p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .so-add-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
        white-space: nowrap;
    }

    .so-add-button:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .so-alert {
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .so-alert-success {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .so-alert-danger {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .so-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .so-table-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .so-table-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .so-table-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .so-table-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .so-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .so-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .so-table thead th {
        padding: 13px 15px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .so-table tbody td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .so-table tbody tr:last-child td {
        border-bottom: none;
    }

    .so-table tbody tr:hover {
        background: #f8fafc;
    }

    .so-number {
        color: #2563eb;
        font-weight: 700;
        white-space: nowrap;
    }

    .so-customer {
        color: #172554;
        font-weight: 600;
    }

    .so-quantity {
        font-weight: 600;
        color: #334155;
    }

    .so-status {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .so-status-draft {
        background: #fef3c7;
        color: #b45309;
    }

    .so-status-confirmed {
        background: #dcfce7;
        color: #15803d;
    }

    .so-status-cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .so-status-default {
        background: #f1f5f9;
        color: #475569;
    }

    .so-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .so-action-btn {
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
        transition: .2s;
        white-space: nowrap;
    }

    .so-btn-edit {
        background: #fef3c7;
        color: #b45309;
    }

    .so-btn-edit:hover {
        background: #fde68a;
        color: #92400e;
    }

    .so-btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }

    .so-btn-delete:hover {
        background: #fecaca;
        color: #991b1b;
    }

    .so-btn-confirm {
        background: #dcfce7;
        color: #15803d;
    }

    .so-btn-confirm:hover {
        background: #bbf7d0;
        color: #166534;
    }

    .so-action-form {
        display: inline-flex;
        margin: 0;
    }

    .so-empty {
        text-align: center !important;
        padding: 35px 15px !important;
        color: #94a3b8 !important;
    }

    .so-pagination {
        padding: 16px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 640px) {
        .so-page-header {
            align-items: flex-start;
        }

        .so-add-button {
            width: 100%;
        }

        .so-heading-text h3 {
            font-size: 18px;
        }
    }
</style>

<div class="so-page">

    <div class="so-page-header">
        <div class="so-heading">
            <div class="so-heading-icon">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="25"
         height="25"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round">
        <circle cx="9" cy="21" r="1"/>
        <circle cx="20" cy="21" r="1"/>
        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        <path d="M12 9h6"/>
        <path d="M15 6v6"/>
    </svg>            </div>

            <div class="so-heading-text">
                <h3>Daftar Sales Order</h3>
                <p>Kelola pesanan produk dari pelanggan.</p>
            </div>
        </div>

        @if(auth()->user()->role === 'sales')
            <a href="{{ route('sales-orders.create') }}" class="so-add-button">
                <i class="fas fa-plus"></i>
                Tambah SO
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="so-alert so-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="so-alert so-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="so-alert so-alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="so-table-card">

        <div class="so-table-header">
            <h4>Data Sales Order</h4>
            <p>Informasi pesanan pelanggan dan status pemrosesannya.</p>
        </div>

        <div class="so-table-wrapper">
            <table class="so-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID SO</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Produk</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($salesOrders as $so)
                        <tr>
                            <td>
                                {{ $salesOrders->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="so-number">
                                    SO-{{ $so->so_id }}
                                </span>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($so->order_date)->format('d-m-Y') }}
                            </td>

                            <td>
                                <span class="so-customer">
                                    {{ $so->customer->customer_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="so-quantity">
                                    {{ $so->details->sum('quantity') }}
                                </span>
                            </td>

                            <td>
                                @if($so->status === 'Draft')
                                    <span class="so-status so-status-draft">
                                        Draft
                                    </span>
                                @elseif($so->status === 'Confirmed')
                                    <span class="so-status so-status-confirmed">
                                        Confirmed
                                    </span>
                                @elseif($so->status === 'Cancelled')
                                    <span class="so-status so-status-cancelled">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="so-status so-status-default">
                                        {{ $so->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($so->status === 'Draft' && auth()->user()->role === 'sales')

                                    <div class="so-actions">

                                        <a href="{{ route('sales-orders.edit', $so->so_id) }}"
                                           class="so-action-btn so-btn-edit">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('sales-orders.destroy', $so->so_id) }}"
                                              method="POST"
                                              class="so-action-form"
                                              onsubmit="return confirm('Yakin ingin menghapus Sales Order ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="so-action-btn so-btn-delete">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                        <form action="{{ route('sales-orders.confirm', $so->so_id) }}"
                                              method="POST"
                                              class="so-action-form"
                                              onsubmit="return confirm('Apakah Anda yakin ingin mengonfirmasi Sales Order ini? Stok akan diperiksa dan direservasi.')">
                                            @csrf

                                            <button type="submit"
                                                    class="so-action-btn so-btn-confirm">
                                                <i class="fas fa-check"></i>
                                                Konfirmasi
                                            </button>
                                        </form>

                                    </div>

                                @else
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="so-empty">
                                <i class="fas fa-inbox" style="font-size:25px; display:block; margin-bottom:9px;"></i>
                                Belum ada data Sales Order.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="so-pagination">
            {{ $salesOrders->links() }}
        </div>

    </div>

</div>

@endsection

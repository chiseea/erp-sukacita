
@extends('layouts.app')

@section('title', 'Batch Kedaluwarsa - Sukacita ERP')
@section('page-heading', 'Batch Kedaluwarsa')

@section('content')

<style>
    .expired-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .expired-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .expired-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .expired-heading-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fee2e2;
        color: #dc2626;
        font-size: 22px;
        font-weight: 700;
    }

    .expired-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .expired-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* BACK BUTTON */
    .expired-back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 9px 17px;
        border: 1px solid #2563eb;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        box-shadow: 0 5px 14px rgba(37, 99, 235, .22);
        transition: all .2s ease;
    }

    .expired-back-btn:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        color: #ffffff;
        box-shadow: 0 7px 17px rgba(37, 99, 235, .30);
        transform: translateY(-1px);
    }

    .expired-back-icon {
        font-size: 17px;
        line-height: 1;
    }

    /* TABLE CARD */
    .expired-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 13px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, .05);
    }

    .expired-table-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .expired-table-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .expired-table-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .expired-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .expired-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .expired-table thead {
        background: #eff6ff;
    }

    .expired-table th {
        padding: 14px 15px;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .expired-table td {
        padding: 15px;
        color: #475569;
        font-size: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .expired-table tbody tr:hover {
        background: #fffafa;
    }

    .expired-number {
        color: #94a3b8 !important;
        font-weight: 600;
    }

    .expired-product-name {
        color: #172554;
        font-weight: 650;
    }

    .expired-batch-number {
        color: #1e40af;
        font-weight: 600;
    }

    .expired-date {
        color: #b91c1c;
        font-weight: 600;
        white-space: nowrap;
    }

    .expired-quantity {
        color: #172554;
        font-weight: 700;
    }

    /* STATUS */
    .expired-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 20px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 11px;
        font-weight: 700;
    }

    .expired-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #dc2626;
    }

    /* EMPTY & PAGINATION */
    .expired-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .expired-pagination {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .expired-header {
            align-items: flex-start;
        }

        .expired-back-btn {
            width: 100%;
        }
    }
</style>

<div class="expired-page">

    {{-- HEADER --}}
    <div class="expired-header">

        <div class="expired-heading">
            <div class="expired-heading-icon">
                !
            </div>

            <div>
                <h3>Daftar Batch Kedaluwarsa</h3>
                <p>Daftar batch produk yang sudah melewati tanggal kedaluwarsa.</p>
            </div>
        </div>

        <a href="{{ route('inventories.index') }}"
           class="expired-back-btn">
            <span class="expired-back-icon">←</span>
            <span>Kembali ke Inventory</span>
        </a>

    </div>

    {{-- EXPIRED TABLE --}}
    <div class="expired-table-card">

        <div class="expired-table-header">
            <h4>Data Batch Kedaluwarsa</h4>
            <p>Informasi batch yang berstatus kedaluwarsa dan sisa stoknya.</p>
        </div>

        <div class="expired-table-wrapper">

            <table class="expired-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Nomor Batch</th>
                        <th>Tanggal Kedaluwarsa</th>
                        <th>Sisa Stok Batch</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($expiredBatches as $batch)

                        <tr>
                            <td class="expired-number">
                                {{ $expiredBatches->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="expired-product-name">
                                    {{ $batch->product->product_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="expired-batch-number">
                                    {{ $batch->batch_number }}
                                </span>
                            </td>

                            <td>
                                <span class="expired-date">
                                    {{ $batch->expiration_date
                                        ? \Carbon\Carbon::parse($batch->expiration_date)->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="expired-quantity">
                                    {{ $batch->remaining_quantity }}
                                </span>
                            </td>

                            <td>
                                <span class="expired-status">
                                    <span class="expired-status-dot"></span>
                                    Expired
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="expired-empty">
                                Belum ada batch kedaluwarsa.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($expiredBatches->hasPages())
            <div class="expired-pagination">
                {{ $expiredBatches->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

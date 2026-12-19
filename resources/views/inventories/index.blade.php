
@extends('layouts.app')

@section('title', 'Data Inventory - Sukacita ERP')
@section('page-heading', 'Data Inventory')

@section('content')

<style>
    .inventory-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .inventory-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .inventory-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .inventory-heading-icon {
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

    .inventory-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .inventory-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* EXPIRED BUTTON */
    .inventory-expired-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 9px 17px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        box-shadow: 0 5px 14px rgba(220, 38, 38, .18);
        transition: all .2s ease;
    }

    .inventory-expired-btn:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        color: #ffffff;
        box-shadow: 0 7px 17px rgba(220, 38, 38, .27);
        transform: translateY(-1px);
    }

    .inventory-expired-icon {
        font-size: 17px;
        line-height: 1;
    }

    /* TABLE CARD */
    .inventory-table-card {
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 13px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, .05);
    }

    .inventory-table-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .inventory-table-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .inventory-table-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .inventory-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .inventory-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .inventory-table thead {
        background: #eff6ff;
    }

    .inventory-table th {
        padding: 14px 15px;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .inventory-table td {
        padding: 15px;
        color: #475569;
        font-size: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .inventory-table tbody tr:hover {
        background: #f8fbff;
    }

    .inventory-number {
        color: #94a3b8 !important;
        font-weight: 600;
    }

    .inventory-product-name {
        color: #172554;
        font-weight: 650;
    }

    .inventory-category {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    /* STOCK VALUES */
    .inventory-stock {
        color: #172554;
        font-size: 13px;
        font-weight: 600;
    }

    .inventory-reserved {
        color: #d97706;
        font-size: 13px;
        font-weight: 700;
    }

    .inventory-available {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        padding: 6px 11px;
        border-radius: 8px;
        background: #dcfce7;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
    }

    .inventory-available-empty {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* EMPTY & PAGINATION */
    .inventory-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .inventory-pagination {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .inventory-header {
            align-items: flex-start;
        }

        .inventory-expired-btn {
            width: 100%;
        }
    }
</style>

<div class="inventory-page">

    {{-- HEADER --}}
    <div class="inventory-header">

        <div class="inventory-heading">
            <div class="inventory-heading-icon">
                ▦
            </div>

            <div>
                <h3>Daftar Inventory</h3>
                <p>Informasi stok produk yang tersedia di gudang.</p>
            </div>
        </div>

        <a href="{{ route('inventories.expired') }}"
           class="inventory-expired-btn">
            <span class="inventory-expired-icon">!</span>
            <span>Batch Kedaluwarsa</span>
        </a>

    </div>

    {{-- INVENTORY TABLE --}}
    <div class="inventory-table-card">

        <div class="inventory-table-header">
            <h4>Data Stok Inventory</h4>
            <p>Pemantauan stok fisik, stok yang dipesan, dan stok siap digunakan.</p>
        </div>

        <div class="inventory-table-wrapper">

            <table class="inventory-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia di Gudang</th>
                        <th>Stok Dipesan</th>
                        <th>Stok Siap Digunakan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($inventories as $inventory)

                        <tr>
                            <td class="inventory-number">
                                {{ $inventories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="inventory-product-name">
                                    {{ $inventory->product->product_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="inventory-category">
                                    {{ $inventory->product->category ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="inventory-stock">
                                    {{ $inventory->stock_on_hand }}
                                </span>
                            </td>

                            <td>
                                <span class="inventory-reserved">
                                    {{ $inventory->reserved_stock }}
                                </span>
                            </td>

                            <td>
                                @if($inventory->available_stock > 0)
                                    <span class="inventory-available">
                                        {{ $inventory->available_stock }}
                                    </span>
                                @else
                                    <span class="inventory-available inventory-available-empty">
                                        {{ $inventory->available_stock }}
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="inventory-empty">
                                Belum ada data inventory.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($inventories->hasPages())
            <div class="inventory-pagination">
                {{ $inventories->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

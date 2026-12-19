
@extends('layouts.app')

@section('title', 'Data Product - Sukacita ERP')
@section('page-heading', 'Data Product')

@section('content')

@php
    $isAdmin = auth()->user()->role === 'admin';
    $totalProducts = $products->total();

    $fifoProducts = $products->getCollection()
        ->where('stock_removal_method', 'FIFO')
        ->count();

    $fefoProducts = $products->getCollection()
        ->where('stock_removal_method', 'FEFO')
        ->count();
@endphp

<style>
    .product-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #172554;
    }

    /* HEADER */
    .product-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        flex-wrap: wrap;
    }

    .product-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-heading-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #dbeafe;
        color: #2563eb;
        font-size: 23px;
        font-weight: 700;
    }

    .product-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.3;
    }

    .product-heading p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    /* BUTTON TAMBAH */


.product-add-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 42px;
    padding: 9px 17px;
    border: none;
    border-radius: 13px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    box-shadow: 0 5px 14px rgba(37, 99, 235, 0.22);
    transition: all 0.2s ease;
}

.product-add-btn:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    color: #ffffff;
    box-shadow: 0 7px 17px rgba(37, 99, 235, 0.30);
    transform: translateY(-1px);
}

.product-add-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: 800;
    line-height: 1;
}


    /* SUMMARY */
    .product-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .product-summary-card {
        padding: 18px;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 13px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, .05);
    }

    .product-summary-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .product-summary-value {
        margin-top: 7px;
        color: #172554;
        font-size: 25px;
        font-weight: 700;
    }

    .product-summary-note {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11px;
    }

    /* TABLE */
    .product-table-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 13px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, .05);
    }

    .product-table-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .product-table-header h4 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    .product-table-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .product-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .product-table thead {
        background: #eff6ff;
    }

    .product-table th {
        padding: 13px 15px;
        color: #1e40af;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .product-table td {
        padding: 14px 15px;
        color: #475569;
        font-size: 12px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .product-table tbody tr:hover {
        background: #f8fbff;
    }

    .product-number {
        color: #94a3b8 !important;
        font-weight: 600;
    }

    .product-name {
        color: #172554;
        font-weight: 650;
    }

    .product-price {
        color: #1e40af;
        font-weight: 700;
        white-space: nowrap;
    }

    /* FIFO / FEFO */
    .product-method {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .product-method-fifo {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .product-method-fefo {
        background: #dcfce7;
        color: #15803d;
    }

    /* ACTION */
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

    /* EMPTY & PAGINATION */
    .product-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .product-pagination {
        padding: 15px 20px;
        border-top: 1px solid #e2e8f0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .product-summary {
            grid-template-columns: 1fr;
        }

        .product-header {
            align-items: flex-start;
        }

        .product-add-btn {
            width: 100%;
        }
    }
</style>

<div class="product-page">

    {{-- HEADER --}}
    <div class="product-header">

        <div class="product-heading">
            <div class="product-heading-icon">
                ▦
            </div>

            <div>
                <h3>Daftar Produk</h3>
                <p>Kelola informasi dan data produk perusahaan.</p>
            </div>
        </div>

        {{-- Tambah Produk hanya untuk Admin --}}
        @if($isAdmin)
            <a href="{{ route('products.create') }}" class="product-add-btn">
                <span class="product-add-icon">+</span>
                <span>Tambah Produk</span>
            </a>
        @endif

    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="product-summary">

        <div class="product-summary-card">
            <div class="product-summary-label">Total Produk</div>
            <div class="product-summary-value">{{ $totalProducts }}</div>
            <div class="product-summary-note">Seluruh data produk</div>
        </div>

        <div class="product-summary-card">
            <div class="product-summary-label">Metode FIFO</div>
            <div class="product-summary-value">{{ $fifoProducts }}</div>
            <div class="product-summary-note">Produk dengan metode FIFO</div>
        </div>

        <div class="product-summary-card">
            <div class="product-summary-label">Metode FEFO</div>
            <div class="product-summary-value">{{ $fefoProducts }}</div>
            <div class="product-summary-note">Produk dengan metode FEFO</div>
        </div>

    </div>

    {{-- PRODUCT TABLE --}}
    <div class="product-table-card">

        <div class="product-table-header">
            <h4>Data Produk</h4>
            <p>Daftar informasi produk yang terdaftar dalam sistem ERP.</p>
        </div>

        <div class="product-table-wrapper">

            <table class="product-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Variasi</th>
                        <th>Ukuran</th>
                        <th>Harga</th>
                        <th>Metode Stok</th>

                        @if($isAdmin)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>
                            <td class="product-number">
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="product-name">
                                    {{ $product->product_name }}
                                </span>
                            </td>

                            <td>{{ $product->category ?? '-' }}</td>

                            <td>{{ $product->variation ?? '-' }}</td>

                            <td>{{ $product->size ?? '-' }}</td>

                            <td>
                                <span class="product-price">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @if($product->stock_removal_method == 'FIFO')
                                    <span class="product-method product-method-fifo">
                                        FIFO
                                    </span>
                                @else
                                    <span class="product-method product-method-fefo">
                                        FEFO
                                    </span>
                                @endif
                            </td>

                            {{-- Edit dan Hapus hanya untuk Admin --}}
                            @if($isAdmin)
                                <td>
                                    <div class="product-actions">

                                        <a href="{{ route('products.edit', $product->product_id) }}"
                                           class="product-action-btn product-edit-btn">
                                            ✎
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product->product_id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="product-action-btn product-delete-btn">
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
                            <td colspan="{{ $isAdmin ? 8 : 7 }}"
                                class="product-empty">
                                Belum ada data produk.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($products->hasPages())
            <div class="product-pagination">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

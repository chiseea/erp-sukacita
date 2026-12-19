
@extends('layouts.app')

@section('title', 'Tambah Goods Issue - Sukacita ERP')
@section('page-heading', 'Tambah Goods Issue')

@section('content')

<style>
    .gi-form {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .gi-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }

    .gi-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .gi-card-header h3 {
        margin: 0;
        font-size: 18px;
        color: #1e293b;
    }

    .gi-description {
        color: #64748b;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .gi-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .gi-form .form-group {
        margin-bottom: 0;
        min-width: 0;
    }

    .gi-form label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .gi-form input,
    .gi-form select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background: #fff;
        color: #334155;
        font-size: 14px;
        box-sizing: border-box;
    }

    .gi-form input:focus,
    .gi-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
    }

    .gi-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
    }

    .gi-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
        background: #fff;
    }

    .gi-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .gi-table td {
        padding: 15px 16px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }

    .gi-table tbody tr:last-child td {
        border-bottom: none;
    }

    .gi-table tbody tr:hover {
        background: #f8fafc;
    }

    .gi-empty-row {
        text-align: center;
        color: #64748b !important;
        padding: 28px 16px !important;
    }

    .gi-method {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
    }

    .gi-error-list {
        margin: 10px 0 0;
        padding-left: 20px;
    }

    .gi-empty-state {
        padding: 22px;
        border: 1px solid #fed7aa;
        background: #fff7ed;
        color: #9a3412;
        border-radius: 9px;
        font-size: 14px;
    }

    .gi-empty-state strong {
        display: block;
        margin-bottom: 5px;
    }

    .gi-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .gi-form-footer .btn {
        min-height: 42px;
        padding: 10px 18px;
    }

    @media (max-width: 650px) {
        .gi-card {
            padding: 17px;
        }

        .gi-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .gi-info-grid {
            grid-template-columns: 1fr;
        }

        .gi-form-footer {
            flex-direction: column;
        }

        .gi-form-footer .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="content">

    {{-- HEADER --}}
    <div class="content-header">
        <div>
            <h3>Form Pengeluaran Barang</h3>
            <p style="color: #64748b; margin-top: 7px;">
                Catat pengeluaran barang berdasarkan Sales Order yang telah dikonfirmasi.
            </p>
        </div>

        <a href="{{ route('goods-issues.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="gi-error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($salesOrders->isEmpty())

        <div class="gi-empty-state">
            <strong>Sales Order Belum Tersedia</strong>
            Tidak ada Sales Order berstatus Confirmed yang dapat diproses
            menjadi Goods Issue.
        </div>

    @else

        <form action="{{ route('goods-issues.store') }}"
              method="POST"
              class="gi-form">

            @csrf

            {{-- INFORMASI PENGELUARAN --}}
            <div class="gi-card">

                <div class="gi-card-header">
                    <div>
                        <h3>Informasi Pengeluaran</h3>
                        <p class="gi-description">
                            Tentukan tanggal pengeluaran dan Sales Order
                            yang akan diproses.
                        </p>
                    </div>
                </div>

                <div class="gi-info-grid">

                    <div class="form-group">
                        <label for="issue_date">
                            Tanggal Pengeluaran
                        </label>

                        <input
                            type="date"
                            id="issue_date"
                            name="issue_date"
                            value="{{ old('issue_date', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="so_id">Sales Order</label>

                        <select name="so_id" id="so_id" required>
                            <option value="">-- Pilih Sales Order --</option>

                            @foreach ($salesOrders as $so)
                                <option
                                    value="{{ $so->so_id }}"
                                    @selected(old('so_id') == $so->so_id)
                                >
                                    SO-{{ $so->so_id }} -
                                    {{ $so->customer->customer_name ?? '-' }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

            </div>

            {{-- DETAIL BARANG --}}
            <div class="gi-card">

                <div class="gi-card-header">
                    <div>
                        <h3>Detail Barang yang Akan Dikeluarkan</h3>
                        <p class="gi-description">
                            Periksa produk, jumlah pesanan, dan metode
                            pengeluaran sebelum menyimpan transaksi.
                        </p>
                    </div>
                </div>

                <div class="gi-table-wrapper">

                    <table class="gi-table">

                        <thead>
                            <tr>
                                <th style="width: 45%;">Produk</th>
                                <th style="width: 25%;">Jumlah Pesanan</th>
                                <th style="width: 30%;">Metode Pengeluaran</th>
                            </tr>
                        </thead>

                        <tbody id="detail-container">

                            <tr>
                                <td colspan="3" class="gi-empty-row">
                                    Pilih Sales Order untuk melihat detail barang.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <p class="gi-description" style="margin-top: 15px;">
                    Sistem akan memilih Batch/Lot secara otomatis berdasarkan
                    metode FIFO atau FEFO yang ditentukan pada produk.
                </p>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="gi-card">

                <div class="gi-form-footer">

                    <a href="{{ route('goods-issues.index') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Goods Issue
                    </button>

                </div>

            </div>

        </form>

    @endif

</div>

@if (!$salesOrders->isEmpty())

<script>
    const salesOrderSelect = document.getElementById('so_id');
    const detailContainer = document.getElementById('detail-container');

    // Data detail produk berdasarkan Sales Order
    const salesOrderData = @json(
        $salesOrders->mapWithKeys(function ($so) {
            return [
                $so->so_id => $so->details->map(function ($detail) {
                    return [
                        'product_name' => $detail->product->product_name ?? '-',
                        'quantity' => $detail->quantity,
                        'method' => $detail->product->stock_removal_method ?? '-'
                    ];
                })->values()->all()
            ];
        })
    );

    // Memperbarui detail berdasarkan Sales Order
    function updateSalesOrderDetails() {

        const selectedSO = salesOrderSelect.value;
        const details = salesOrderData[selectedSO] || [];

        detailContainer.innerHTML = '';

        if (details.length === 0) {

            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 3;
            cell.className = 'gi-empty-row';
            cell.textContent = selectedSO
                ? 'Tidak ada detail produk pada Sales Order ini.'
                : 'Pilih Sales Order untuk melihat detail barang.';

            row.appendChild(cell);
            detailContainer.appendChild(row);

            return;
        }

        details.forEach(detail => {

            const row = document.createElement('tr');

            const productCell = document.createElement('td');
            productCell.textContent = detail.product_name;

            const quantityCell = document.createElement('td');
            quantityCell.textContent = detail.quantity + ' unit';

            const methodCell = document.createElement('td');

            const methodBadge = document.createElement('span');
            methodBadge.className = 'gi-method';
            methodBadge.textContent = detail.method;

            methodCell.appendChild(methodBadge);

            row.appendChild(productCell);
            row.appendChild(quantityCell);
            row.appendChild(methodCell);

            detailContainer.appendChild(row);
        });
    }

    // Ketika Sales Order berubah
    salesOrderSelect.addEventListener('change', updateSalesOrderDetails);

    // Tampilkan detail jika ada pilihan lama
    updateSalesOrderDetails();
</script>

@endif

@endsection

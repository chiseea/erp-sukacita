
@extends('layouts.app')

@section('title', 'Create Invoice - Sukacita ERP')
@section('page-heading', 'Create Invoice')

@section('content')

<div class="content">

    <div class="content-header">
        <h3>Buat Invoice Baru</h3>

        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin-bottom:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div style="
            background:#fff;
            padding:22px;
            border:1px solid #e2e8f0;
            border-radius:10px;
            margin-bottom:20px;
        ">

            <h4 style="margin-top:0;margin-bottom:20px;">
                Informasi Invoice
            </h4>

            <div style="margin-bottom:20px;">

                <label for="so_id" style="display:block;margin-bottom:8px;font-weight:600;">
                    Pilih Sales Order
                </label>

                <select name="so_id"
                        id="so_id"
                        required
                        style="width:100%;padding:11px;border:1px solid #cbd5e1;border-radius:6px;">

                    <option value="">-- Pilih Sales Order --</option>

                    @foreach($salesOrders as $salesOrder)
                        <option value="{{ $salesOrder->so_id }}"
                            {{ old('so_id') == $salesOrder->so_id ? 'selected' : '' }}>
                            SO-{{ $salesOrder->so_id }}
                            - {{ $salesOrder->customer->customer_name ?? 'Customer' }}
                        </option>
                    @endforeach

                </select>

                @if($salesOrders->isEmpty())
                    <p style="color:#dc2626;font-size:13px;margin-top:10px;">
                        Tidak ada Sales Order yang memenuhi syarat untuk dibuatkan Invoice.
                    </p>
                @else
                    <small style="color:#64748b;">
                        Hanya Sales Order yang seluruh barangnya sudah dikeluarkan yang ditampilkan.
                    </small>
                @endif

            </div>

            <div style="
                display:grid;
                grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
                gap:20px;
            ">

                <div>
                    <label style="display:block;color:#64748b;font-size:13px;">
                        Customer
                    </label>

                    <strong id="customer_name">-</strong>
                </div>

                <div>
                    <label style="display:block;color:#64748b;font-size:13px;">
                        Tanggal Sales Order
                    </label>

                    <strong id="order_date">-</strong>
                </div>

                <div>
                    <label style="display:block;color:#64748b;font-size:13px;">
                        Jumlah Produk
                    </label>

                    <strong id="product_count">-</strong>
                </div>

            </div>

        </div>

        <div style="
            background:#fff;
            padding:22px;
            border:1px solid #e2e8f0;
            border-radius:10px;
        ">

            <h4 style="margin-top:0;margin-bottom:20px;">
                Detail Produk Invoice
            </h4>

            <div style="overflow-x:auto;">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Quantity</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody id="product_table">
                        <tr>
                            <td colspan="5" style="text-align:center;padding:25px;color:#64748b;">
                                Pilih Sales Order untuk menampilkan detail produk.
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>

            <div style="
                display:flex;
                justify-content:flex-end;
                margin-top:25px;
            ">

                <div style="
                    min-width:250px;
                    padding:18px;
                    background:#f8fafc;
                    border-radius:8px;
                ">

                    <div style="color:#64748b;font-size:13px;">
                        Total Invoice
                    </div>

                    <h2 id="grand_total" style="margin:8px 0;color:#1e40af;">
                        Rp 0
                    </h2>

                </div>

            </div>

            <div style="margin-top:25px;display:flex;gap:10px;">

                <button type="submit"
                        class="btn btn-primary"
                        {{ $salesOrders->isEmpty() ? 'disabled' : '' }}>
                    Simpan Invoice
                </button>

                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                    Batal
                </a>

            </div>

        </div>

    </form>

</div>

@php
    $invoiceSalesOrders = $salesOrders->map(function ($salesOrder) {
        return [
            'id' => $salesOrder->so_id,
            'customer' => $salesOrder->customer->customer_name ?? '-',
            'date' => $salesOrder->order_date,
            'details' => $salesOrder->details->map(function ($detail) {
                return [
                    'product' => $detail->product->product_name ?? '-',
                    'quantity' => $detail->quantity,
                    'price' => (float) $detail->unit_price,
                ];
            })->values()->all(),
        ];
    })->values()->all();
@endphp

<script>
    const salesOrders = {{ Illuminate\Support\Js::from($invoiceSalesOrders) }};

    const selectSO = document.getElementById('so_id');

    function formatRupiah(value) {
        return 'Rp ' + Number(value).toLocaleString('id-ID', {
            maximumFractionDigits: 0
        });
    }

    function showSalesOrder() {

        const selectedId = selectSO.value;

        const salesOrder = salesOrders.find(
            item => String(item.id) === String(selectedId)
        );

        const table = document.getElementById('product_table');

        if (!salesOrder) {

            document.getElementById('customer_name').textContent = '-';
            document.getElementById('order_date').textContent = '-';
            document.getElementById('product_count').textContent = '-';
            document.getElementById('grand_total').textContent = 'Rp 0';

            table.innerHTML = `
                <tr>
                    <td colspan="5" style="text-align:center;padding:25px;color:#64748b;">
                        Pilih Sales Order untuk menampilkan detail produk.
                    </td>
                </tr>
            `;

            return;
        }

        document.getElementById('customer_name').textContent =
            salesOrder.customer;

        document.getElementById('order_date').textContent =
            salesOrder.date;

        document.getElementById('product_count').textContent =
            salesOrder.details.length + ' produk';

        let total = 0;

        table.innerHTML = '';

        salesOrder.details.forEach((detail, index) => {

            const subtotal = detail.quantity * detail.price;

            total += subtotal;

            const row = document.createElement('tr');

            const values = [
                index + 1,
                detail.product,
                detail.quantity,
                formatRupiah(detail.price),
                formatRupiah(subtotal)
            ];

            values.forEach((value, cellIndex) => {

                const cell = document.createElement('td');

                if (cellIndex === 4) {

                    const strong = document.createElement('strong');

                    strong.textContent = value;

                    cell.appendChild(strong);

                } else {

                    cell.textContent = value;

                }

                row.appendChild(cell);

            });

            table.appendChild(row);

        });

        document.getElementById('grand_total').textContent =
            formatRupiah(total);

    }

    selectSO.addEventListener('change', showSalesOrder);

    // Menampilkan kembali pilihan jika validasi sebelumnya gagal
    showSalesOrder();

</script>



<style>
    /* =========================
       CREATE INVOICE
    ========================== */

    .content {
        width: 100%;
    }

    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .content-header h3 {
        color: #172554;
        font-size: 21px;
        font-weight: 700;
        margin: 0;
    }

    /* =========================
       ALERT
    ========================== */

    .content .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .content .alert-danger {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .content .alert ul {
        margin-top: 7px;
        padding-left: 20px;
    }

    /* =========================
       FORM CARDS
    ========================== */

    .content form > div {
        background: #fff !important;
        padding: 24px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 13px !important;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        margin-bottom: 20px !important;
    }

    .content form > div h4 {
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        padding-bottom: 14px;
        border-bottom: 1px solid #e2e8f0;
    }

    /* =========================
       FORM INPUT
    ========================== */

    .content form label {
        color: #334155 !important;
        font-size: 13px;
        font-weight: 600 !important;
    }

    .content form select {
        width: 100%;
        padding: 11px 13px !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        background: #fff;
        color: #334155;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .content form select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .content form small {
        display: block;
        margin-top: 8px;
        color: #64748b !important;
        font-size: 12px;
    }

    /* =========================
       SALES ORDER INFORMATION
    ========================== */

    .content form > div:first-child > div:last-child {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
        gap: 15px !important;
        margin-top: 22px;
    }

    .content form > div:first-child > div:last-child > div {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 15px;
        min-width: 0;
    }

    .content form > div:first-child > div:last-child label {
        display: block;
        margin-bottom: 8px;
        color: #64748b !important;
        font-size: 11px !important;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .content form > div:first-child > div:last-child strong {
        color: #172554;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    /* =========================
       PRODUCT TABLE
    ========================== */

    .content form > div:nth-child(2) > div:first-of-type {
        width: 100%;
        overflow-x: auto;
        border-radius: 9px;
    }

    .content form table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .content form table thead th {
        padding: 13px 15px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .content form table tbody td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .content form table tbody tr:last-child td {
        border-bottom: none;
    }

    .content form table tbody tr:hover {
        background: #f8fafc;
    }

    /* =========================
       GRAND TOTAL
    ========================== */

    .content form > div:nth-child(2) > div:nth-of-type(2) {
        margin-top: 24px !important;
    }

    .content form > div:nth-child(2) > div:nth-of-type(2) > div {
        min-width: 270px !important;
        padding: 20px !important;
        background: #eff6ff !important;
        border: 1px solid #dbeafe;
        border-radius: 10px !important;
    }

    .content form > div:nth-child(2) > div:nth-of-type(2) h2 {
        color: #1d4ed8 !important;
        font-size: 24px;
        font-weight: 800;
    }

    /* =========================
       ACTION BUTTONS
    ========================== */

    .content form > div:nth-child(2) > div:last-child {
        display: flex;
        align-items: center;
        gap: 10px !important;
        flex-wrap: wrap;
        margin-top: 24px !important;
    }

    .content .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .2s;
    }

    .content .btn-primary {
        background: #2563eb;
        color: #fff;
    }

    .content .btn-primary:hover {
        background: #1d4ed8;
    }

    .content .btn-primary:disabled {
        background: #94a3b8;
        cursor: not-allowed;
        opacity: .7;
    }

    .content .btn-secondary {
        background: #f1f5f9;
        color: #334155;
        border-color: #e2e8f0;
    }

    .content .btn-secondary:hover {
        background: #e2e8f0;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 700px) {
        .content form > div:first-child > div:last-child {
            grid-template-columns: 1fr !important;
        }

        .content form > div {
            padding: 18px !important;
        }
    }

    @media (max-width: 480px) {
        .content-header h3 {
            font-size: 18px;
        }

        .content-header > a {
            width: 100%;
            justify-content: center;
        }

        .content form > div:nth-child(2) > div:last-child {
            flex-direction: column;
            align-items: stretch;
        }

        .content form > div:nth-child(2) > div:last-child .btn {
            width: 100%;
        }

        .content form > div:nth-child(2) > div:nth-of-type(2) > div {
            min-width: 100% !important;
        }
    }
</style>


@endsection

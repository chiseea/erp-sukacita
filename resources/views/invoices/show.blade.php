
@extends('layouts.app')

@section('title', 'Invoice Detail - Sukacita ERP')
@section('page-heading', 'Invoice Detail')

@section('content')

<style>
    .invoice-page {
        width: 100%;
    }

    .invoice-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .invoice-heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .invoice-heading-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 14px;
        flex-shrink: 0;
    }

    .invoice-heading-text h3 {
        margin: 0;
        color: #172554;
        font-size: 21px;
        font-weight: 700;
    }

    .invoice-heading-text p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .invoice-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 15px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .invoice-back-btn:hover {
        background: #e2e8f0;
        color: #334155;
    }

    .invoice-alert {
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .invoice-alert-success {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .invoice-alert-danger {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .invoice-document {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .invoice-document-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        flex-wrap: wrap;
        padding-bottom: 25px;
        border-bottom: 1px solid #e2e8f0;
        margin-bottom: 25px;
    }

    .invoice-company h2 {
        margin: 0;
        color: #1e3a8a;
        font-size: 24px;
        font-weight: 800;
        letter-spacing: .3px;
    }

    .invoice-company p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
    }

    .invoice-title {
        text-align: right;
    }

    .invoice-title h2 {
        margin: 0 0 5px;
        color: #172554;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .invoice-number {
        color: #2563eb;
        font-size: 17px;
        font-weight: 700;
    }

    .invoice-info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .invoice-info-card {
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        min-width: 0;
    }

    .invoice-info-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 9px;
    }

    .invoice-info-value {
        color: #172554;
        font-size: 13px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .invoice-info-sub {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
        overflow-wrap: anywhere;
    }

    .invoice-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .invoice-section-title {
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 15px;
    }

    .invoice-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .invoice-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .invoice-table thead th {
        padding: 13px 15px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .invoice-table tbody td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .invoice-table tbody tr:last-child td {
        border-bottom: none;
    }

    .invoice-product-name {
        color: #172554;
        font-weight: 600;
    }

    .invoice-empty {
        text-align: center !important;
        padding: 25px !important;
        color: #94a3b8 !important;
    }

    .invoice-total-wrapper {
        display: flex;
        justify-content: flex-end;
        margin-top: 25px;
    }

    .invoice-total-card {
        width: 310px;
        max-width: 100%;
        padding: 20px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 11px;
    }

    .invoice-total-label {
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .invoice-total-amount {
        margin: 8px 0 0;
        color: #1d4ed8;
        font-size: 25px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .invoice-footer {
        border-top: 1px solid #e2e8f0;
        margin-top: 30px;
        padding-top: 18px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .invoice-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .invoice-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .invoice-pay-btn {
        background: #2563eb;
        color: #fff;
    }

    .invoice-pay-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .invoice-print-btn {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }

    .invoice-print-btn:hover {
        background: #e2e8f0;
    }

    .invoice-action-form {
        margin: 0;
    }

    @media (max-width: 900px) {
        .invoice-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .invoice-document {
            padding: 18px;
        }

        .invoice-info-grid {
            grid-template-columns: 1fr;
        }

        .invoice-title {
            text-align: left;
        }

        .invoice-actions {
            flex-direction: column;
        }

        .invoice-action-btn {
            width: 100%;
        }

        .invoice-total-wrapper {
            justify-content: stretch;
        }

        .invoice-total-card {
            width: 100%;
        }
    }

    @media print {
        @page {
            size: A4;
            margin: 15mm;
        }

        body * {
            visibility: hidden !important;
        }

        #invoice-print,
        #invoice-print * {
            visibility: visible !important;
        }

        #invoice-print {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .invoice-document-header {
            break-inside: avoid;
        }

        .invoice-info-grid,
        .invoice-total-wrapper,
        .invoice-footer {
            break-inside: avoid;
        }

        .invoice-table tr {
            break-inside: avoid;
        }
    }


<style>
    /* =========================
       INVOICE PAGE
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

    .alert {
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .alert-success {
        background: #dcfce7;
        color: #15803d;
        border-color: #bbf7d0;
    }

    .alert-danger {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    /* =========================
       INVOICE DOCUMENT
    ========================== */

    #invoice-print {
        background: #fff;
        padding: 30px;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    #invoice-print h2 {
        color: #172554;
    }

    #invoice-print h4 {
        color: #172554;
        font-size: 15px;
        font-weight: 700;
    }

    #invoice-print p {
        line-height: 1.6;
    }

    /* =========================
       INVOICE TABLE
    ========================== */

    #invoice-print table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    #invoice-print thead th {
        padding: 13px 15px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    #invoice-print tbody td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    #invoice-print tbody tr:last-child td {
        border-bottom: none;
    }

    #invoice-print tbody tr:hover {
        background: #f8fafc;
    }

    /* =========================
       ACTION BUTTONS
    ========================== */

    .content > div:last-child {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .content .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 16px;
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

    @media (max-width: 600px) {
        #invoice-print {
            padding: 18px !important;
        }

        #invoice-print > div:first-child {
            text-align: left !important;
        }

        .content-header h3 {
            font-size: 18px;
        }

        .content > div:last-child {
            flex-direction: column;
        }

        .content > div:last-child .btn {
            width: 100%;
        }
    }

    /* =========================
       PRINT
    ========================== */

    @media print {
        body * {
            visibility: hidden;
        }

        #invoice-print,
        #invoice-print * {
            visibility: visible;
        }

        #invoice-print {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 10px !important;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }
    }
</style>

</style>

<div class="invoice-page">

    {{-- Page Header --}}
    <div class="invoice-page-header">

        <div class="invoice-heading">
            <div class="invoice-heading-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="25"
                     height="25"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="M8 13h8"/>
                    <path d="M8 17h8"/>
                </svg>
            </div>

            <div class="invoice-heading-text">
                <h3>Detail Invoice</h3>
                <p>Informasi tagihan dan transaksi pelanggan.</p>
            </div>
        </div>

        <a href="{{ route('invoices.index') }}" class="invoice-back-btn">
            <span>&larr;</span>
            Kembali
        </a>

    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="invoice-alert invoice-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="invoice-alert invoice-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @php
        $status = strtolower($invoice->status);

        $statusStyles = [
            'paid' => [
                'label' => 'Paid',
                'background' => '#dcfce7',
                'color' => '#166534',
            ],
            'unpaid' => [
                'label' => 'Unpaid',
                'background' => '#fef3c7',
                'color' => '#92400e',
            ],
            'draft' => [
                'label' => 'Draft',
                'background' => '#e2e8f0',
                'color' => '#475569',
            ],
            'overdue' => [
                'label' => 'Overdue',
                'background' => '#fee2e2',
                'color' => '#991b1b',
            ],
        ];

        $badge = $statusStyles[$status] ?? [
            'label' => ucfirst($status),
            'background' => '#f1f5f9',
            'color' => '#334155',
        ];
    @endphp

    {{-- Invoice Document --}}
    <div id="invoice-print" class="invoice-document">

        {{-- Invoice Header --}}
        <div class="invoice-document-header">

            <div class="invoice-company">
                <h2>SUKACITA ERP</h2>
                <p>Invoice Pembelian Produk</p>
            </div>

            <div class="invoice-title">
                <h2>INVOICE</h2>
                <div class="invoice-number">
                    INV-{{ $invoice->invoice_id }}
                </div>
            </div>

        </div>

        {{-- Invoice Information --}}
        <div class="invoice-info-grid">

            <div class="invoice-info-card">
                <div class="invoice-info-label">
                    Customer
                </div>

                <div class="invoice-info-value">
                    {{ $invoice->salesOrder->customer->customer_name ?? '-' }}
                </div>

                <div class="invoice-info-sub">
                    {{ $invoice->salesOrder->customer->contact ?? '-' }}
                </div>
            </div>

            <div class="invoice-info-card">
                <div class="invoice-info-label">
                    Invoice Date
                </div>

                <div class="invoice-info-value">
                    {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d F Y') }}
                </div>
            </div>

            <div class="invoice-info-card">
                <div class="invoice-info-label">
                    Sales Order
                </div>

                <div class="invoice-info-value">
                    SO-{{ $invoice->so_id }}
                </div>
            </div>

            <div class="invoice-info-card">
                <div class="invoice-info-label">
                    Payment Status
                </div>

                <span class="invoice-status"
                      style="background:{{ $badge['background'] }}; color:{{ $badge['color'] }};">
                    {{ $badge['label'] }}
                </span>
            </div>

        </div>

        {{-- Product Details --}}
        <h4 class="invoice-section-title">
            Detail Produk
        </h4>

        <div class="invoice-table-wrapper">

            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Quantity</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($invoice->details as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="invoice-product-name">
                                    {{ $detail->product->product_name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $detail->quantity }}
                            </td>

                            <td>
                                Rp {{ number_format($detail->unit_price, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="invoice-empty">
                                Belum ada detail produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        {{-- Total Amount --}}
        <div class="invoice-total-wrapper">

            <div class="invoice-total-card">
                <div class="invoice-total-label">
                    Total Amount
                </div>

                <h2 class="invoice-total-amount">
                    Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                </h2>
            </div>

        </div>

        {{-- Footer --}}
        <div class="invoice-footer">
            Terima kasih telah melakukan transaksi bersama Sukacita Kokoh Bersama.
        </div>

    </div>

    {{-- Action Buttons --}}
    <div class="invoice-actions">

        @if(auth()->user()->role === 'sales' && strtolower($invoice->status) !== 'paid')

            <form action="{{ route('invoices.payment', $invoice->invoice_id) }}"
                  method="POST"
                  class="invoice-action-form"
                  onsubmit="return confirm('Apakah pembayaran invoice ini sudah diterima?')">

                @csrf
                @method('PATCH')

                <button type="submit" class="invoice-action-btn invoice-pay-btn">
                    Tandai Sudah Dibayar
                </button>

            </form>

        @endif

        <button type="button"
                onclick="window.print()"
                class="invoice-action-btn invoice-print-btn">
            Cetak Invoice
        </button>

    </div>

</div>

@endsection

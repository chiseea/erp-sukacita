
@extends('layouts.app')

@section('title', 'Invoice - Sukacita ERP')
@section('page-heading', 'Invoice')

@section('content')

<div class="content">

    <div class="content-header">
        <h3>Daftar Invoice</h3>

        {{-- Buat Invoice hanya untuk Sales --}}
@if(auth()->user()->role === 'sales')
    <a href="{{ route('invoices.create') }}" class="btn btn-primary">
        + Buat Invoice
    </a>
@endif
    </div>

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

    {{-- Statistik Invoice --}}
    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
        gap:15px;
        margin-bottom:25px;
    ">

        <div style="background:#fff;padding:20px;border-radius:10px;border:1px solid #e2e8f0;">
            <div style="color:#64748b;font-size:13px;">Total Invoice</div>
            <h2 style="margin:8px 0 0;color:#1e293b;">
                {{ $totalInvoices }}
            </h2>
        </div>

        <div style="background:#fff;padding:20px;border-radius:10px;border:1px solid #e2e8f0;">
            <div style="color:#64748b;font-size:13px;">Unpaid</div>
            <h2 style="margin:8px 0 0;color:#d97706;">
                {{ $unpaidInvoices }}
            </h2>
        </div>

        <div style="background:#fff;padding:20px;border-radius:10px;border:1px solid #e2e8f0;">
            <div style="color:#64748b;font-size:13px;">Paid</div>
            <h2 style="margin:8px 0 0;color:#16a34a;">
                {{ $paidInvoices }}
            </h2>
        </div>

        <div style="background:#fff;padding:20px;border-radius:10px;border:1px solid #e2e8f0;">
            <div style="color:#64748b;font-size:13px;">Total Revenue (Paid)</div>
            <h2 style="margin:8px 0 0;color:#2563eb;font-size:21px;">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    {{-- Tabel Invoice --}}
    <div style="overflow-x:auto;">

        <table>
            <thead>
                <tr>
                    <th>ID Invoice</th>
                    <th>Tanggal</th>
                    <th>Sales Order</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($invoices as $invoice)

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

                    <tr>
                        <td>
                            <strong>INV-{{ $invoice->invoice_id }}</strong>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}
                        </td>

                        <td>
                            SO-{{ $invoice->so_id }}
                        </td>

                        <td>
                            {{ $invoice->salesOrder->customer->customer_name ?? '-' }}
                        </td>

                        <td>
                            <strong>
                                Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            <span style="
                                display:inline-block;
                                padding:6px 12px;
                                border-radius:20px;
                                font-size:12px;
                                font-weight:600;
                                background:{{ $badge['background'] }};
                                color:{{ $badge['color'] }};
                                white-space:nowrap;
                            ">
                                {{ $badge['label'] }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('invoices.show', $invoice->invoice_id) }}"
                               class="btn btn-primary"
                               style="padding:6px 12px;font-size:12px;">
                                Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px;">
                            Belum ada data Invoice.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

<style>
    /* =========================
       INVOICE INDEX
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
        padding: 12px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .content .alert-success {
        background: #dcfce7;
        color: #15803d;
        border-color: #bbf7d0;
    }

    .content .alert-danger {
        background: #fee2e2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    /* =========================
       BUTTON
    ========================== */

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
        color: #fff;
    }

    /* =========================
       STATISTIC CARDS
    ========================== */

    .content > div:nth-of-type(2) {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 15px !important;
        margin-bottom: 25px !important;
    }

    .content > div:nth-of-type(2) > div {
        background: #fff !important;
        padding: 20px !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
        transition: .2s;
        min-width: 0;
    }

    .content > div:nth-of-type(2) > div:hover {
        border-color: #bfdbfe !important;
        transform: translateY(-2px);
    }

    .content > div:nth-of-type(2) > div > div {
        color: #64748b !important;
        font-size: 12px !important;
        font-weight: 600;
    }

    .content > div:nth-of-type(2) > div h2 {
        margin-top: 10px !important;
        font-size: 25px !important;
        font-weight: 800;
    }

    /* =========================
       INVOICE TABLE CARD
    ========================== */

    .content > div:nth-of-type(3) {
        width: 100%;
        overflow-x: auto;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .content table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .content table thead th {
        padding: 14px 15px;
        background: #eff6ff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1px solid #dbeafe;
        white-space: nowrap;
    }

    .content table tbody td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .content table tbody tr:last-child td {
        border-bottom: none;
    }

    .content table tbody tr:hover {
        background: #f8fafc;
    }

    .content table tbody td strong {
        color: #172554;
        font-weight: 700;
    }

    /* =========================
       RESPONSIVE
    ========================== */

    @media (max-width: 900px) {
        .content > div:nth-of-type(2) {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
    }

    @media (max-width: 550px) {
        .content-header h3 {
            font-size: 18px;
        }

        .content-header > a {
            width: 100%;
            justify-content: center;
        }

        .content > div:nth-of-type(2) {
            grid-template-columns: 1fr !important;
        }

        .content > div:nth-of-type(2) > div h2 {
            font-size: 22px !important;
        }
    }
</style>

@endsection

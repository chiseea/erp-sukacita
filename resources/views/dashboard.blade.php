
@extends('layouts.app')

@section('title', 'Dashboard BI - ERP Sukacita')
@section('page-heading', 'Business Intelligence Dashboard - Business Overview')

@section('content')

<style>

/* =========================================================
   ERP SUKACITA - BUSINESS INTELLIGENCE DASHBOARD
   Minimalist Enterprise Design
   ========================================================= */

/* ROOT VARIABLES */
:root {
    --bi-navy: #173B65;
    --bi-navy-dark: #102C4D;
    --bi-blue: #2563EB;
    --bi-blue-light: #60A5FA;
    --bi-blue-soft: #EFF6FF;

    --bi-bg: #F5F7FB;
    --bi-white: #FFFFFF;

    --bi-text: #172033;
    --bi-muted: #64748B;
    --bi-border: #E2E8F0;

    --bi-green: #16845B;
    --bi-green-soft: #EAF7F0;

    --bi-orange: #B77908;
    --bi-orange-soft: #FFF7E6;

    --bi-red: #DC4C4C;
    --bi-red-soft: #FFF0F0;

    --bi-radius: 12px;
    --bi-shadow: 0 2px 10px rgba(23, 59, 101, .045);

    --bi-font: 'Inter', -apple-system, BlinkMacSystemFont,
               'Segoe UI', sans-serif;
}

/* =========================================================
   GLOBAL
   ========================================================= */

.bi-dashboard {
    width: 100%;
    color: var(--bi-text);
    font-family: var(--bi-font);
    font-size: 13px;
    line-height: 1.6;
}

.bi-dashboard *,
.bi-dashboard *::before,
.bi-dashboard *::after {
    box-sizing: border-box;
}

.bi-dashboard h1,
.bi-dashboard h2,
.bi-dashboard h3,
.bi-dashboard h4,
.bi-dashboard p {
    margin-top: 0;
}

.bi-dashboard h1,
.bi-dashboard h2,
.bi-dashboard h3,
.bi-dashboard h4 {
    color: var(--bi-text);
}

.bi-dashboard a {
    text-decoration: none;
}

/* =========================================================
   HERO HEADER
   ========================================================= */

.bi-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    overflow: hidden;

    padding: 27px 30px;
    margin-bottom: 24px;

    color: #FFFFFF;
    background: linear-gradient(
        115deg,
        #173B65 0%,
        #20548B 58%,
        #2563EB 100%
    );

    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(23, 59, 101, .12);
}

.bi-hero::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: 8%;
    top: -175px;

    border: 1px solid rgba(255, 255, 255, .12);
    border-radius: 50%;

    box-shadow:
        0 0 0 35px rgba(255, 255, 255, .035),
        0 0 0 70px rgba(255, 255, 255, .025);

    pointer-events: none;
}

.bi-hero-content,
.bi-hero-actions {
    position: relative;
    z-index: 1;
}

.bi-hero-content {
    min-width: 0;
}

.bi-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    margin-bottom: 8px;

    color: #BFDBFE;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.1px;
    text-transform: uppercase;
}

.bi-hero h1 {
    margin-bottom: 5px;
    color: #FFFFFF;

    font-size: 23px;
    font-weight: 650;
    letter-spacing: -.4px;
    line-height: 1.3;
}

.bi-hero p {
    margin-bottom: 0;
    color: #DBEAFE;
    font-size: 12px;
    font-weight: 400;
}

/* HERO ACTIONS */

.bi-hero-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    flex-shrink: 0;
}

/* REPORTING PERIOD */

.bi-hero-period {
    flex-shrink: 0;
    min-width: 125px;

    padding: 10px 16px;

    color: #FFFFFF;
    background: rgba(255, 255, 255, .13);
    border: 1px solid rgba(255, 255, 255, .22);
    border-radius: 9px;

    text-align: center;
    backdrop-filter: blur(8px);
}

.bi-hero-period span {
    display: block;
    color: #BFDBFE;

    font-size: 9px;
    font-weight: 600;
    letter-spacing: .8px;
}

.bi-hero-period strong {
    display: block;
    margin-top: 2px;

    font-size: 17px;
    font-weight: 650;
}

/* PDF BUTTON */

.bi-pdf-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    padding: 10px 14px;

    color: var(--bi-blue);
    background: #FFFFFF;

    border: 1px solid #DBEAFE;
    border-radius: 9px;

    font-family: var(--bi-font);
    font-size: 11px;
    font-weight: 600;

    white-space: nowrap;
    cursor: pointer;

    box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
    transition: all .2s ease;
}

.bi-pdf-button:hover {
    color: #1D4ED8;
    background: #EFF6FF;
    border-color: #93C5FD;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(37, 99, 235, .10);
}

.bi-pdf-button:active {
    transform: scale(.97);
}

.bi-pdf-button:disabled {
    opacity: .6;
    cursor: wait;
    transform: none;
}

.pdf-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 22px;
    height: 22px;
    flex-shrink: 0;

    color: var(--bi-blue);
    background: var(--bi-blue-soft);
    border-radius: 6px;

    font-size: 14px;
    font-weight: 600;
}

/* =========================================================
   SECTION HEADING
   ========================================================= */

.bi-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;

    margin: 27px 0 13px;
}

.bi-section-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.bi-section-mark {
    width: 4px;
    height: 25px;
    flex-shrink: 0;

    background: linear-gradient(
        180deg,
        var(--bi-blue),
        var(--bi-blue-light)
    );

    border-radius: 5px;
}

.bi-section-heading h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 650;
    letter-spacing: -.2px;
}

.bi-section-heading p {
    margin: 2px 0 0;
    color: var(--bi-muted);
    font-size: 11px;
}

/* =========================================================
   KPI CARDS
   ========================================================= */

.bi-kpi-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 25px;
}

.bi-kpi {
    position: relative;
    min-width: 0;
    overflow: hidden;

    padding: 18px 17px 17px;

    background: var(--bi-white);
    border: 1px solid var(--bi-border);
    border-radius: var(--bi-radius);
    box-shadow: var(--bi-shadow);

    transition: transform .2s ease, box-shadow .2s ease;
}

.bi-kpi:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(23, 59, 101, .08);
}

.bi-kpi::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;

    width: 100%;
    height: 3px;

    background: var(--kpi-accent, var(--bi-blue));
}

.bi-kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-bottom: 14px;
}

.bi-kpi-label {
    color: var(--bi-muted);
    font-size: 11px;
    font-weight: 500;
}

.bi-kpi-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;
    flex-shrink: 0;

    color: var(--kpi-accent, var(--bi-blue));
    background: var(--kpi-soft, var(--bi-blue-soft));
    border-radius: 9px;

    font-size: 12px;
    font-weight: 650;
}

.bi-kpi-value {
    color: var(--bi-navy-dark);

    font-size: clamp(20px, 2vw, 26px);
    font-weight: 650;
    line-height: 1.3;
    letter-spacing: -.5px;

    overflow-wrap: anywhere;
}

.bi-kpi-description {
    margin-top: 7px;
    color: #94A3B8;
    font-size: 10px;
}

/* =========================================================
   CONTENT GRID & PANELS
   ========================================================= */

.bi-grid-two {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 17px;
}

.bi-panel {
    min-width: 0;
    padding: 20px;

    background: var(--bi-white);
    border: 1px solid var(--bi-border);
    border-radius: var(--bi-radius);
    box-shadow: var(--bi-shadow);
}

.bi-panel-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;

    padding-bottom: 14px;
    margin-bottom: 16px;

    border-bottom: 1px solid #EEF2F7;
}

.bi-panel-heading {
    display: flex;
    align-items: flex-start;
    gap: 11px;
}

.bi-panel-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 34px;
    height: 34px;
    flex-shrink: 0;

    color: var(--bi-blue);
    background: var(--bi-blue-soft);
    border-radius: 9px;

    font-size: 11px;
    font-weight: 650;
}

.bi-panel-header h3 {
    margin: 1px 0 3px;

    color: var(--bi-navy-dark);
    font-size: 13px;
    font-weight: 650;
}

.bi-panel-header p {
    margin: 0;
    color: var(--bi-muted);
    font-size: 10px;
    line-height: 1.6;
}

/* =========================================================
   CHARTS
   ========================================================= */

.bi-chart-container {
    position: relative;
    width: 100%;
    height: 260px;
    min-width: 0;
}

.bi-operational-chart-container {
    position: relative;
    width: 100%;
    height: 230px;
    min-width: 0;
}

.bi-chart-container canvas,
.bi-operational-chart-container canvas {
    display: block;
    max-width: 100%;
}

.bi-chart-empty {
    display: flex;
    align-items: center;
    justify-content: center;

    min-height: 180px;
    padding: 20px;

    color: var(--bi-muted);
    background: #F8FAFC;
    border: 1px dashed #CBD5E1;
    border-radius: 10px;

    font-size: 11px;
    text-align: center;
}

/* =========================================================
   TABLES
   ========================================================= */

.bi-table-wrapper {
    width: 100%;
    overflow-x: auto;

    border: 1px solid #EDF1F6;
    border-radius: 9px;

    scrollbar-width: thin;
    scrollbar-color: #CBD5E1 transparent;
}

.bi-table {
    width: 100%;
    min-width: 600px;

    border-collapse: separate;
    border-spacing: 0;

    background: #FFFFFF;
}

.bi-table thead th {
    padding: 12px 13px;

    color: #52647C;
    background: #F5F8FC;
    border-bottom: 1px solid #E8EEF5;

    font-size: 9px;
    font-weight: 650;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
}

.bi-table tbody td {
    padding: 12px 13px;

    color: #475569;
    border-bottom: 1px solid #F0F3F7;

    font-size: 11px;
    vertical-align: middle;
}

.bi-table tbody tr:last-child td {
    border-bottom: none;
}

.bi-table tbody tr {
    transition: background .15s ease;
}

.bi-table tbody tr:hover td {
    background: #F8FBFF;
}

.bi-table tbody td:first-child {
    color: var(--bi-navy-dark);
}

.bi-table strong {
    font-weight: 600;
}

.bi-table .bi-empty {
    padding: 23px 14px;
    color: #94A3B8;
    text-align: center;
}

/* TABLE SUBHEADING */

.bi-table-subheading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    margin: 17px 0 9px;

    color: var(--bi-navy);
    font-size: 10px;
    font-weight: 650;
    letter-spacing: .5px;
    text-transform: uppercase;
}

/* =========================================================
   STATUS BADGES
   ========================================================= */

.bi-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 5px 9px;

    border: 1px solid transparent;
    border-radius: 20px;

    font-size: 9px;
    font-weight: 600;
    line-height: 1.3;
    white-space: nowrap;
}

.status-success,
.bi-status.status-confirmed,
.bi-status.status-completed,
.bi-status.status-paid,
.bi-status.status-saleable,
.bi-status.status-received {
    color: #137A50;
    background: var(--bi-green-soft);
    border-color: #C9EBD9;
}

.status-warning,
.bi-status.status-draft,
.bi-status.status-pending,
.bi-status.status-unpaid {
    color: #986700;
    background: var(--bi-orange-soft);
    border-color: #F5E2B5;
}

.status-danger,
.bi-status.status-cancelled,
.bi-status.status-expired,
.bi-status.status-rejected {
    color: #B83232;
    background: var(--bi-red-soft);
    border-color: #F5D0D0;
}

.status-info,
.bi-status.status-approved,
.bi-status.status-processing {
    color: #2457A6;
    background: #EFF6FF;
    border-color: #D5E5FC;
}

/* =========================================================
   FORECASTING
   ========================================================= */

.bi-forecast-panel {
    margin-bottom: 17px;
}

.bi-forecast-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;

    padding: 15px 17px;
    margin-bottom: 17px;

    color: #855D08;
    background: #FFFAEB;
    border: 1px solid #F3E3B6;
    border-radius: 10px;
}

.bi-forecast-notice.is-success {
    color: #176B4B;
    background: #EFFAF4;
    border-color: #CDEBDD;
}

.bi-forecast-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 30px;
    height: 30px;
    flex-shrink: 0;

    color: #A7790B;
    background: #F8EDCC;
    border-radius: 8px;

    font-weight: 650;
}

.bi-forecast-notice.is-success .bi-forecast-icon {
    color: #168354;
    background: #D9F2E4;
}

.bi-forecast-notice strong {
    display: block;
    margin: 1px 0 3px;

    font-size: 11px;
    font-weight: 650;
}

.bi-forecast-notice p {
    margin: 0;
    color: inherit;
    font-size: 10px;
    line-height: 1.7;
    opacity: .9;
}

.bi-method-note {
    padding: 14px 16px;
    margin-top: 16px;

    background: #F7F9FC;
    border: 1px solid #E8EDF4;
    border-radius: 9px;
}

.bi-method-note strong {
    display: block;
    margin-bottom: 5px;

    color: var(--bi-navy);
    font-size: 10px;
    font-weight: 650;
}

.bi-method-note p {
    margin: 0;
    color: var(--bi-muted);
    font-size: 10px;
    line-height: 1.8;
}

/* =========================================================
   EXPIRATION
   ========================================================= */

.bi-expiry-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 17px;
}

.bi-expiry-card {
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 15px 17px;

    background: #FFFFFF;
    border: 1px solid var(--bi-border);
    border-radius: 10px;
}

.bi-expiry-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 39px;
    height: 39px;
    flex-shrink: 0;

    border-radius: 10px;
    font-size: 15px;
    font-weight: 650;
}

.bi-expiry-icon.expired {
    color: var(--bi-red);
    background: var(--bi-red-soft);
}

.bi-expiry-icon.near {
    color: #B77908;
    background: var(--bi-orange-soft);
}

.bi-expiry-label {
    color: var(--bi-muted);
    font-size: 10px;
    font-weight: 500;
}

.bi-expiry-value {
    margin-top: 1px;

    color: var(--bi-navy-dark);
    font-size: 21px;
    font-weight: 650;
    line-height: 1.3;
}

/* =========================================================
   BUTTON
   ========================================================= */

.bi-view-all {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;

    padding: 8px 13px;

    color: #FFFFFF !important;
    background: var(--bi-blue);
    border: 1px solid var(--bi-blue);
    border-radius: 8px;

    font-size: 10px;
    font-weight: 600;

    transition: background .2s ease, transform .2s ease;
}

.bi-view-all:hover {
    color: #FFFFFF !important;
    background: #1D4ED8;
    transform: translateY(-1px);
}

/* =========================================================
   FOOTER
   ========================================================= */

.bi-footer {
    padding: 19px 10px 7px;
    margin-top: 5px;

    color: #94A3B8;
    border-top: 1px solid var(--bi-border);

    text-align: center;
    font-size: 10px;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 1250px) {
    .bi-kpi-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .bi-grid-two {
        grid-template-columns: 1fr;
    }

    .bi-kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .bi-hero {
        flex-wrap: wrap;
    }

    .bi-hero-actions {
        width: 100%;
        justify-content: flex-start;
    }
}

@media (max-width: 600px) {
    .bi-hero {
        align-items: flex-start;
        flex-direction: column;
        gap: 17px;

        padding: 22px;
    }

    .bi-hero h1 {
        font-size: 20px;
    }

    .bi-hero-actions {
        width: 100%;
        justify-content: flex-start;
        flex-wrap: wrap;
    }

    .bi-hero-period {
        min-width: 110px;
    }

    .bi-kpi-grid {
        gap: 10px;
    }

    .bi-kpi {
        padding: 14px;
    }

    .bi-kpi-value {
        font-size: 20px;
    }

    .bi-kpi-label {
        font-size: 10px;
    }

    .bi-kpi-icon {
        width: 31px;
        height: 31px;
        font-size: 10px;
    }

    .bi-panel {
        padding: 15px;
    }

    .bi-panel-header {
        gap: 8px;
    }

    .bi-chart-container {
        height: 225px;
    }

    .bi-operational-chart-container {
        height: 210px;
    }

    .bi-expiry-summary {
        grid-template-columns: 1fr;
    }

    .bi-section-heading {
        margin-top: 22px;
    }

    .bi-table {
        min-width: 650px;
    }
}

@media (max-width: 380px) {
    .bi-kpi-grid {
        grid-template-columns: 1fr;
    }
}

/* =========================================================
   ACCESSIBILITY - REDUCED MOTION
   ========================================================= */

@media (prefers-reduced-motion: reduce) {
    .bi-dashboard *,
    .bi-dashboard *::before,
    .bi-dashboard *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
    }
}

</style>


<div class="bi-dashboard">

    {{-- =====================================================
         1. HEADER
    ====================================================== --}}

    <div class="bi-hero">
        <div class="bi-hero-content">
            <div class="bi-eyebrow">
                <span>●</span>
                BUSINESS INTELLIGENCE
            </div>

            <h1>Business Overview</h1>

            <p>
                Ringkasan performa dan aktivitas bisnis
                PT Sukacita Kokoh Bersama.
            </p>
        </div>
     <div class="bi-hero-actions">
        <button type="button"
                id="downloadDashboardPdf"
                class="bi-pdf-button"
                data-report-year="{{ now()->year }}">
            <span class="pdf-icon">⎙</span>
            <span id="pdfButtonText">Print / Download as PDF</span>
        </button>

        <div class="bi-hero-period">
            <span>REPORTING PERIOD</span>
            <strong>{{ now()->year }}</strong>
        </div>
    </div>
    </div>


    {{-- =====================================================
         2. EXECUTIVE SUMMARY
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Executive Summary</h2>
                <p>Indikator utama performa perusahaan.</p>
            </div>
        </div>
    </div>

    <div class="bi-kpi-grid">

        <div class="bi-kpi" style="--kpi-accent:#16A36A;--kpi-soft:#EAF7F0;">
            <div class="bi-kpi-top">
                <span class="bi-kpi-label">Total Revenue</span>
                <div class="bi-kpi-icon">Rp</div>
            </div>
            <div class="bi-kpi-value">
                Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}
            </div>
            <div class="bi-kpi-description">
                Total invoice berstatus Paid
            </div>
        </div>

        <div class="bi-kpi" style="--kpi-accent:#2563EB;--kpi-soft:#EFF6FF;">
            <div class="bi-kpi-top">
                <span class="bi-kpi-label">Sales Orders</span>
                <div class="bi-kpi-icon">SO</div>
            </div>
            <div class="bi-kpi-value">
                {{ number_format($totalSalesOrders) }}
            </div>
            <div class="bi-kpi-description">
                Total pesanan penjualan
            </div>
        </div>

        <div class="bi-kpi" style="--kpi-accent:#7C5CBA;--kpi-soft:#F2EDFA;">
            <div class="bi-kpi-top">
                <span class="bi-kpi-label">Total Products</span>
                <div class="bi-kpi-icon">PR</div>
            </div>
            <div class="bi-kpi-value">
                {{ number_format($totalProducts) }}
            </div>
            <div class="bi-kpi-description">
                Total produk terdaftar
            </div>
        </div>

        <div class="bi-kpi" style="--kpi-accent:#D28A18;--kpi-soft:#FFF6E7;">
            <div class="bi-kpi-top">
                <span class="bi-kpi-label">Unpaid Invoices</span>
                <div class="bi-kpi-icon">IN</div>
            </div>
            <div class="bi-kpi-value">
                {{ number_format($unpaidInvoices) }}
            </div>
            <div class="bi-kpi-description">
                Invoice belum dibayar
            </div>
        </div>

        <div class="bi-kpi" style="--kpi-accent:#2563EB;--kpi-soft:#EFF6FF;">
            <div class="bi-kpi-top">
                <span class="bi-kpi-label">Approved PO</span>
                <div class="bi-kpi-icon">PO</div>
            </div>
            <div class="bi-kpi-value">
                {{ number_format($approvedPurchaseOrders) }}
            </div>
            <div class="bi-kpi-description">
                Purchase Order disetujui
            </div>
        </div>

    </div>


    {{-- =====================================================
         3. BUSINESS PERFORMANCE ANALYTICS
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Business Performance</h2>
                <p>Analisis pendapatan dan aktivitas pembelian perusahaan.</p>
            </div>
        </div>
    </div>

    <div class="bi-grid-two">

        {{-- REVENUE --}}
        <div class="bi-panel">
            <div class="bi-panel-header">
                <div class="bi-panel-heading">
                    <div class="bi-panel-icon">Rp</div>
                    <div>
                        <h3>Revenue Performance</h3>
                        <p>
                            Pendapatan berdasarkan invoice berstatus Paid
                            selama tahun {{ now()->year }}.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bi-chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- PURCHASING --}}
        <div class="bi-panel">
            <div class="bi-panel-header">
                <div class="bi-panel-heading">
                    <div class="bi-panel-icon">PO</div>
                    <div>
                        <h3>Monthly Purchasing Performance</h3>
                        <p>
                            Nilai Purchase Order berstatus Approved
                            selama tahun {{ now()->year }}.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bi-chart-container">
                <canvas id="purchaseChart"></canvas>
            </div>
        </div>

    </div>


    {{-- =====================================================
         4. PRODUCT & INVENTORY ANALYTICS
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Product & Inventory Analytics</h2>
                <p>Performa produk dan kondisi persediaan perusahaan.</p>
            </div>
        </div>
    </div>

    <div class="bi-grid-two">

        {{-- TOP PRODUCTS --}}
        <div class="bi-panel">
            <div class="bi-panel-header">
                <div class="bi-panel-heading">
                    <div class="bi-panel-icon">TOP</div>
                    <div>
                        <h3>Top 5 Products Issued</h3>
                        <p>
                            Produk dengan jumlah pengeluaran terbanyak
                            berdasarkan transaksi Goods Issue.
                        </p>
                    </div>
                </div>
            </div>

            @if ($topSellingProducts->isNotEmpty())
                <div class="bi-operational-chart-container">
                    <canvas id="topProductsChart"></canvas>
                </div>
            @else
                <div class="bi-chart-empty">
                    Belum ada data Sales Order terkonfirmasi.
                </div>
            @endif

            <div class="bi-table-subheading">
                Detail Produk dalam Goods Issue
            </div>

            <div class="bi-table-wrapper">
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topSellingProducts as $product)
                            <tr>
                                <td><strong>{{ $product->product_name }}</strong></td>
                                <td>{{ number_format($product->total_quantity) }}</td>
                                <td>
                                    Rp {{ number_format((float) $product->total_sales, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="bi-empty">
                                    Belum ada data penjualan terkonfirmasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        {{-- INVENTORY --}}
        <div class="bi-panel">
            <div class="bi-panel-header">
                <div class="bi-panel-heading">
                    <div class="bi-panel-icon">INV</div>
                    <div>
                        <h3>Inventory Stock Overview</h3>
                        <p>
                            Komposisi stok tersedia dan stok yang
                            telah direservasi.
                        </p>
                    </div>
                </div>
            </div>

            @if ($inventoryOverview->isNotEmpty())
                <div class="bi-operational-chart-container">
                    <canvas id="inventoryChart"></canvas>
                </div>
            @else
                <div class="bi-chart-empty">
                    Belum ada data inventory.
                </div>
            @endif

            <div class="bi-table-subheading">
                Detail Stok Produk
            </div>

            <div class="bi-table-wrapper">
                <table class="bi-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>On Hand</th>
                            <th>Reserved</th>
                            <th>Available</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($inventoryOverview as $inventory)
                            <tr>
                                <td><strong>{{ $inventory->product_name }}</strong></td>
                                <td>{{ number_format($inventory->stock_on_hand) }}</td>
                                <td>{{ number_format($inventory->reserved_stock) }}</td>
                                <td>{{ number_format($inventory->available_stock) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="bi-empty">
                                    Belum ada data inventory.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>


    {{-- =====================================================
         5. INVENTORY FORECASTING
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Inventory Forecasting</h2>
                <p>Analisis kebutuhan persediaan menggunakan Moving Average 3 Bulan.</p>
            </div>
        </div>
    </div>

    <div class="bi-panel bi-forecast-panel">

        <div class="bi-panel-header">
            <div class="bi-panel-heading">
                <div class="bi-panel-icon">FC</div>
                <div>
                    <h3>Inventory Demand Forecast</h3>
                    <p>
                        Analisis riwayat barang keluar untuk memperkirakan
                        kebutuhan persediaan periode berikutnya.
                    </p>
                </div>
            </div>

            @if ($forecastReady)
                <span class="bi-status status-success">Forecasting Aktif</span>
            @else
                <span class="bi-status status-warning">Data Belum Mencukupi</span>
            @endif
        </div>

        @if (!$forecastReady)
            <div class="bi-forecast-notice">
                <div class="bi-forecast-icon">!</div>
                <div>
                    <strong>Forecasting Belum Aktif</strong>
                    <p>
                        {{ $forecastMessage }}
                        Prediksi baru akan ditampilkan setelah riwayat
                        Goods Issue memenuhi kebutuhan periode historis.
                    </p>
                </div>
            </div>
        @else
            <div class="bi-forecast-notice is-success">
                <div class="bi-forecast-icon">✓</div>
                <div>
                    <strong>Forecasting Berhasil Dihitung</strong>
                    <p>
                        Prediksi kebutuhan persediaan dihitung menggunakan
                        rata-rata pemakaian tiga bulan terakhir yang telah selesai.
                    </p>
                </div>
            </div>
        @endif

        <div class="bi-table-subheading">
            Inventory Usage Overview
        </div>

        <div class="bi-table-wrapper">
            <table class="bi-table" style="min-width:1100px;">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Stock On Hand</th>
                        <th>Reserved Stock</th>
                        <th>Available Stock</th>
                        <th>Total Issued</th>

                        @foreach ($forecastPeriods as $period)
                            <th>{{ $period['label'] }}</th>
                        @endforeach

                        <th>Average Usage</th>
                        <th>Forecast Next Month</th>
                        <th>Recommended Purchase</th>
                        <th>Forecast Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($forecastOverview as $forecast)
                        <tr>
                            <td><strong>{{ $forecast->product_name }}</strong></td>
                            <td>{{ number_format($forecast->stock_on_hand) }}</td>
                            <td>{{ number_format($forecast->reserved_stock) }}</td>
                            <td>{{ number_format($forecast->available_stock) }}</td>
                            <td>{{ number_format($forecast->total_issued) }}</td>

                            @foreach ($forecast->monthly_usage as $usage)
                                <td>{{ number_format($usage) }}</td>
                            @endforeach

                            <td>
                                @if ($forecast->forecast_ready)
                                    {{ number_format($forecast->average_usage, 2, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($forecast->forecast_ready)
                                    {{ number_format($forecast->forecast_quantity) }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($forecast->forecast_ready)
                                    {{ number_format($forecast->recommended_purchase) }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($forecast->forecast_ready)
                                    <span class="bi-status status-success">Diprediksi</span>
                                @else
                                    <span class="bi-status status-warning">Belum Diprediksi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="bi-empty">
                                Belum ada data inventory untuk forecasting.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bi-method-note">
            <strong>Keterangan Metode</strong>
            <p>
                Moving Average 3 Bulan menghitung rata-rata jumlah barang
                keluar selama tiga bulan historis untuk memperkirakan
                kebutuhan bulan berikutnya. Rekomendasi pembelian dihitung
                dari selisih antara hasil prediksi dan stok tersedia
                (Available Stock). Hasil prediksi hanya ditampilkan apabila
                data historis memenuhi persyaratan sistem.
            </p>
        </div>

    </div>


    {{-- =====================================================
         6. BATCH EXPIRATION MONITORING
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Batch Expiration Monitoring</h2>
                <p>Pemantauan kondisi batch dan tanggal kedaluwarsa produk.</p>
            </div>
        </div>
    </div>

    <div class="bi-panel">

        <div class="bi-panel-header">
            <div class="bi-panel-heading">
                <div class="bi-panel-icon">EXP</div>
                <div>
                    <h3>Expiration Overview</h3>
                    <p>
                        Ringkasan batch kedaluwarsa dan batch yang
                        mendekati tanggal kedaluwarsa.
                    </p>
                </div>
            </div>
        </div>

        <div class="bi-expiry-summary">

            <div class="bi-expiry-card">
                <div class="bi-expiry-icon expired">!</div>
                <div>
                    <div class="bi-expiry-label">Expired Batches</div>
                    <div class="bi-expiry-value">
                        {{ number_format($expiredBatchCount) }}
                    </div>
                </div>
            </div>

            <div class="bi-expiry-card">
                <div class="bi-expiry-icon near">◷</div>
                <div>
                    <div class="bi-expiry-label">Expiring Within 30 Days</div>
                    <div class="bi-expiry-value">
                        {{ number_format($nearExpiryBatchCount) }}
                    </div>
                </div>
            </div>

        </div>

        <div class="bi-table-subheading">
            Batch Expiration Details
        </div>

        <div class="bi-table-wrapper">
            <table class="bi-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Batch Number</th>
                        <th>Remaining</th>
                        <th>Expiration Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($expiringBatches as $batch)

                        @php
                            $expirationDate = \Carbon\Carbon::parse(
                                $batch->expiration_date
                            )->startOfDay();

                            $today = now()->startOfDay();

                            $expired = $expirationDate->lt($today);

                            $nearExpiry = !$expired &&
                                $expirationDate->lte($today->copy()->addDays(30));
                        @endphp

                        <tr>
                            <td><strong>{{ $batch->product_name }}</strong></td>
                            <td>{{ $batch->batch_number }}</td>
                            <td>{{ number_format($batch->remaining_quantity) }}</td>
                            <td>{{ $expirationDate->format('d M Y') }}</td>
                            <td>
                                @if ($expired)
                                    <span class="bi-status status-danger">Expired</span>
                                @elseif ($nearExpiry)
                                    <span class="bi-status status-warning">Near Expiry</span>
                                @else
                                    <span class="bi-status status-success">Saleable</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="bi-empty">
                                Belum ada batch dengan tanggal kedaluwarsa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>


    {{-- =====================================================
         7. RECENT SALES ORDERS
    ====================================================== --}}

    <div class="bi-section-heading">
        <div class="bi-section-title">
            <span class="bi-section-mark"></span>
            <div>
                <h2>Recent Sales Orders</h2>
                <p>Lima transaksi penjualan terbaru.</p>
            </div>
        </div>
    </div>

    <div class="bi-panel">

        <div class="bi-panel-header">
            <div class="bi-panel-heading">
                <div class="bi-panel-icon">SO</div>
                <div>
                    <h3>Latest Transactions</h3>
                    <p>Daftar Sales Order terbaru dari aktivitas penjualan.</p>
                </div>
            </div>

            <a href="{{ route('sales-orders.index') }}" class="bi-view-all">
                Lihat Semua <span>→</span>
            </a>
        </div>

        <div class="bi-table-wrapper">
            <table class="bi-table">
                <thead>
                    <tr>
                        <th>SO Number</th>
                        <th>Customer</th>
                        <th>Order Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentSalesOrders as $order)

                        @php
                            $statusClass = match (strtolower(trim($order->status))) {
                                'confirmed' => 'status-confirmed',
                                'draft' => 'status-draft',
                                'cancelled' => 'status-cancelled',
                                'completed' => 'status-completed',
                                'pending' => 'status-pending',
                                default => '',
                            };
                        @endphp

                        <tr>
                            <td>
                                <strong>SO-{{ $order->so_id }}</strong>
                            </td>

                            <td>{{ $order->customer_name ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                            </td>

                            <td>
                                <span class="bi-status {{ $statusClass }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="bi-empty">
                                Belum ada transaksi Sales Order.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>


    {{-- FOOTER --}}

    <div class="bi-footer">
        ERP Sukacita Kokoh Bersama
        <span style="padding:0 5px;">•</span>
        Business Intelligence Dashboard
    </div>

</div>


{{-- =========================================================
     CHART.JS
========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const labels = [
        'Jan', 'Feb', 'Mar', 'Apr',
        'Mei', 'Jun', 'Jul', 'Agu',
        'Sep', 'Okt', 'Nov', 'Des'
    ];

    const currencyFormatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    });

    const numberFormatter = new Intl.NumberFormat('id-ID');


    // COMMON CHART OPTIONS

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#173B65',
                titleColor: '#FFFFFF',
                bodyColor: '#FFFFFF',
                padding: 11,
                cornerRadius: 8,
                displayColors: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#EDF1F6',
                    drawBorder: false
                },
                border: {
                    display: false
                },
                ticks: {
                    color: '#8492A6',
                    font: {
                        size: 10
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                border: {
                    display: false
                },
                ticks: {
                    color: '#8492A6',
                    font: {
                        size: 10
                    }
                }
            }
        }
    };


    // REVENUE & PURCHASING CHARTS

    function createChart(canvasId, data, label, color) {

        const canvas = document.getElementById(canvasId);

        if (!canvas) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    backgroundColor: color,
                    borderRadius: 5,
                    borderSkipped: false,
                    maxBarThickness: 34,
                    categoryPercentage: .7,
                    barPercentage: .8
                }]
            },
            options: {
                ...commonOptions,
                plugins: {
                    ...commonOptions.plugins,
                    tooltip: {
                        ...commonOptions.plugins.tooltip,
                        callbacks: {
                            label: function(context) {
                                return label + ': ' +
                                    currencyFormatter.format(context.raw);
                            }
                        }
                    }
                },
                scales: {
                    ...commonOptions.scales,
                    y: {
                        ...commonOptions.scales.y,
                        ticks: {
                            color: '#8492A6',
                            font: { size: 10 },
                            callback: function(value) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID', {
                                        notation: 'compact'
                                    }).format(value);
                            }
                        }
                    }
                }
            }
        });
    }


    const revenueData = {{ Illuminate\Support\Js::from($monthlyRevenue) }};
    const purchaseData = {{ Illuminate\Support\Js::from($monthlyPurchases) }};

    createChart(
        'revenueChart',
        revenueData,
        'Revenue',
        '#2563EB'
    );

    createChart(
        'purchaseChart',
        purchaseData,
        'Purchasing',
        '#16A36A'
    );


    // TOP 5 PRODUCTS

    const topProductLabels = {{ Illuminate\Support\Js::from(
        $topSellingProducts->pluck('product_name')->values()
    ) }};

    const topProductQuantities = {{ Illuminate\Support\Js::from(
        $topSellingProducts->pluck('total_quantity')
            ->map(fn ($value) => (int) $value)
            ->values()
    ) }};

    const topProductSales = {{ Illuminate\Support\Js::from(
        $topSellingProducts->pluck('total_sales')
            ->map(fn ($value) => (float) $value)
            ->values()
    ) }};

    const topProductsCanvas = document.getElementById('topProductsChart');

    if (topProductsCanvas) {

        new Chart(topProductsCanvas, {
            type: 'bar',
            data: {
                labels: topProductLabels,
                datasets: [{
                    label: 'Quantity issued',
                    data: topProductQuantities,
                    backgroundColor: '#4B83D8',
                    borderRadius: 5,
                    borderSkipped: false,
                    maxBarThickness: 27
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#173B65',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        padding: 11,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const index = context.dataIndex;

                                return [
                                    'Quantity: ' +
                                    numberFormatter.format(context.raw),
                                    'Total Sales: ' +
                                    currencyFormatter.format(
                                        topProductSales[index] || 0
                                    )
                                ];
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: '#EDF1F6',
                            drawBorder: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#8492A6',
                            precision: 0,
                            font: { size: 10 }
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: '#52647C',
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    }


    // INVENTORY STOCK OVERVIEW

    const inventoryAvailable = {{ (int) $inventoryChartSummary->total_available }};
    const inventoryReserved = {{ (int) $inventoryChartSummary->total_reserved }};

    const inventoryCanvas = document.getElementById('inventoryChart');

    if (inventoryCanvas) {

        new Chart(inventoryCanvas, {
            type: 'doughnut',
            data: {
                labels: [
                    'Available Stock',
                    'Reserved Stock'
                ],
                datasets: [{
                    data: [
                        inventoryAvailable,
                        inventoryReserved
                    ],
                    backgroundColor: [
                        '#16A36A',
                        '#E9A008'
                    ],
                    borderColor: '#FFFFFF',
                    borderWidth: 4,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#52647C',
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 19,
                            font: {
                                size: 10,
                                weight: '600'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#173B65',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        padding: 11,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                const total =
                                    inventoryAvailable + inventoryReserved;

                                const value = Number(context.raw || 0);

                                const percentage = total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : '0.0';

                                return context.label + ': ' +
                                    numberFormatter.format(value) +
                                    ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const downloadButton = document.getElementById('downloadDashboardPdf');
    const buttonText = document.getElementById('pdfButtonText');

    if (!downloadButton) return;

    downloadButton.addEventListener('click', async function () {

        const dashboard = document.querySelector('.bi-dashboard');

        if (!dashboard) {
            alert('Dashboard tidak ditemukan.');
            return;
        }

        if (typeof html2pdf === 'undefined') {
            alert('Library PDF belum berhasil dimuat. Periksa koneksi internet.');
            return;
        }

        const year = downloadButton.dataset.reportYear;

        downloadButton.disabled = true;
        buttonText.textContent = 'Membuat PDF...';

        const options = {
            margin: [8, 8, 8, 8],

            filename: `Laporan_Dashboard_BI_Sukacita_${year}.pdf`,

            image: {
                type: 'jpeg',
                quality: 0.98
            },

            html2canvas: {
                scale: 2,
                useCORS: true,
                backgroundColor: '#f5f7fb',
                logging: false,
                scrollY: 0
            },

            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'landscape'
            },

            pagebreak: {
                mode: ['css', 'legacy'],
                avoid: [
                    '.bi-kpi',
                    '.bi-table tr',
                    '.bi-alert'
                ]
            }
        };

        try {

            await html2pdf()
                .set(options)
                .from(dashboard)
                .save();

        } catch (error) {

            console.error('PDF export error:', error);

            alert('Gagal membuat PDF. Silakan coba kembali.');

        } finally {

            downloadButton.disabled = false;
            buttonText.textContent = 'Download PDF';

        }

    });

});
</script>
@endsection


@extends('layouts.app')

@section('title', 'Data Purchase Request - Sukacita ERP')
@section('page-heading', 'Data Purchase Request')

@section('content')

<style>
    .pr-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 24px;
    }

    .pr-page-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pr-page-icon {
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

    .pr-page-heading h3 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
    }

    .pr-page-heading p {
        margin: 4px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .pr-btn-add {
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

    .pr-btn-add:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .pr-alert {
        margin-bottom: 18px;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
    }

    .pr-alert-success {
        border: 1px solid #bbf7d0;
        background: #dcfce7;
        color: #15803d;
    }

    .pr-alert-danger {
        border: 1px solid #fecaca;
        background: #fee2e2;
        color: #b91c1c;
    }

    .pr-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .04);
    }

    .pr-card-header {
        padding: 17px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pr-card-header h4 {
        margin: 0;
        color: #172554;
        font-size: 14px;
        font-weight: 700;
    }

    .pr-card-header p {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .pr-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .pr-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .pr-table thead {
        background: #eff6ff;
    }

    .pr-table th {
        padding: 14px 15px;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #dbeafe;
    }

    .pr-table td {
        padding: 14px 15px;
        color: #475569;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .pr-table tbody tr:hover {
        background: #f8fbff;
    }

    .pr-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pr-number {
        color: #1d4ed8;
        font-weight: 700;
        white-space: nowrap;
    }

    .pr-date {
        white-space: nowrap;
    }

    .pr-person {
        color: #172554;
        font-weight: 500;
    }

    .pr-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .pr-status-draft,
    .pr-status-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .pr-status-approved {
        background: #dcfce7;
        color: #15803d;
    }

    .pr-status-rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .pr-status-other {
        background: #f1f5f9;
        color: #475569;
    }

    .pr-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        min-width: 190px;
    }

    .pr-btn-edit {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #bfdbfe;
        border-radius: 7px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .pr-btn-edit:hover {
        background: #bfdbfe;
        color: #1e40af;
    }

    .pr-btn-approve {
        padding: 7px 11px;
        border: 1px solid #2563eb;
        border-radius: 7px;
        background: #2563eb;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .pr-btn-approve:hover {
        background: #1d4ed8;
    }

    .pr-btn-delete {
        padding: 7px 11px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .pr-btn-delete:hover {
        background: #fecaca;
    }

    .pr-approved-label {
        display: inline-block;
        color: #15803d;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pr-no-action {
        color: #94a3b8;
        font-size: 13px;
    }

    .pr-empty {
        padding: 35px 15px !important;
        color: #94a3b8 !important;
        text-align: center;
    }

    .pr-pagination {
        display: flex;
        justify-content: flex-end;
        padding: 17px 20px;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 600px) {
        .pr-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .pr-pagination {
            justify-content: center;
        }
    }
</style>

<div class="pr-page-header">

    <div class="pr-page-heading">
        <div class="pr-page-icon">▤</div>

        <div>
            <h3>Daftar Purchase Request</h3>
            <p>Kelola permintaan pembelian barang perusahaan.</p>
        </div>
    </div>

    @if(auth()->user()->role === 'purchasing')
        <a href="{{ route('purchase-requests.create') }}" class="pr-btn-add">
            + Tambah PR
        </a>
    @endif

</div>

@if(session('success'))
    <div class="pr-alert pr-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="pr-alert pr-alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="pr-card">

    <div class="pr-card-header">
        <h4>Data Purchase Request</h4>
        <p>Daftar permintaan pembelian yang tercatat dalam sistem.</p>
    </div>

    <div class="pr-table-wrapper">

        <table class="pr-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID PR</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Dibuat Oleh</th>
                    <th>Disetujui Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($purchaseRequests as $pr)
                    <tr>

                        <td>
                            {{ $purchaseRequests->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="pr-number">
                                PR-{{ $pr->pr_id }}
                            </span>
                        </td>

                        <td>
                            <span class="pr-date">
                                {{ \Carbon\Carbon::parse($pr->pr_date)->format('d-m-Y') }}
                            </span>
                        </td>

                        <td>
                            @if($pr->status === 'Draft')
                                <span class="pr-status pr-status-draft">
                                    Draft
                                </span>
                            @elseif($pr->status === 'Pending')
                                <span class="pr-status pr-status-pending">
                                    Pending
                                </span>
                            @elseif($pr->status === 'Approved')
                                <span class="pr-status pr-status-approved">
                                    Approved
                                </span>
                            @elseif($pr->status === 'Rejected')
                                <span class="pr-status pr-status-rejected">
                                    Rejected
                                </span>
                            @else
                                <span class="pr-status pr-status-other">
                                    {{ $pr->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="pr-person">
                                {{ $pr->creator->name ?? 'Sistem' }}
                            </span>
                        </td>

                        <td>
                            @if($pr->status === 'Approved')
                                <span class="pr-person">
                                    {{ $pr->approver->name ?? '-' }}
                                </span>
                            @else
                                -
                            @endif
                        </td>

                        <td>

                            @if(auth()->user()->role === 'purchasing'
                                && in_array($pr->status, ['Draft', 'Pending'], true))

                                <div class="pr-actions">

                                    <a href="{{ route('purchase-requests.edit', $pr->pr_id) }}"
                                       class="pr-btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('purchase-requests.approve', $pr->pr_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Setujui Purchase Request ini?')">

                                        @csrf

                                        <button type="submit" class="pr-btn-approve">
                                            Setujui PR
                                        </button>

                                    </form>

                                    <form action="{{ route('purchase-requests.destroy', $pr->pr_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus PR ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="pr-btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            @elseif($pr->status === 'Approved')

                                <span class="pr-approved-label">
                                    Sudah disetujui
                                </span>

                            @else

                                <span class="pr-no-action">-</span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="pr-empty">
                            Belum ada data Purchase Request.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pr-pagination">
        {{ $purchaseRequests->links() }}
    </div>

</div>

@endsection

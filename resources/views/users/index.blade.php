@extends('layouts.app')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

@php
    $totalUsers = $users->total();
    $activeUsers = $users->getCollection()->where('is_active', true)->count();
    $inactiveUsers = $users->getCollection()->where('is_active', false)->count();
@endphp

<style>
    .um-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #1e293b;
    }

    .um-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .um-heading-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .um-heading-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        color: #2563eb;
        background: #eaf2ff;
        font-size: 23px;
    }

    .um-heading h2 {
        margin: 0;
        color: #172554;
        font-size: 23px;
        font-weight: 750;
        letter-spacing: -.5px;
    }

    .um-heading p {
        margin: 5px 0 0;
        color: #8491a5;
        font-size: 13px;
    }

    .um-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 18px;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        box-shadow: 0 5px 12px rgba(37, 99, 235, .19);
        transition: .2s ease;
    }

    .um-add-btn:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(37, 99, 235, .22);
    }

    .um-add-btn span {
        font-size: 19px;
        line-height: 12px;
    }

    /* Summary cards */
    .um-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .um-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 105px;
        padding: 20px;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e9eef5;
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .035);
    }

    .um-stat::after {
        content: "";
        position: absolute;
        right: -20px;
        top: -30px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: var(--soft);
        opacity: .65;
    }

    .um-stat-icon {
        z-index: 1;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
        background: var(--soft);
        color: var(--accent);
        font-size: 21px;
    }

    .um-stat-info {
        z-index: 1;
    }

    .um-stat-info small {
        display: block;
        color: #8491a5;
        font-size: 12px;
        font-weight: 550;
        margin-bottom: 6px;
    }

    .um-stat-info strong {
        color: #172554;
        font-size: 25px;
        font-weight: 750;
        line-height: 1;
    }

    /* Alerts */
    .um-alert {
        padding: 14px 17px;
        border-radius: 10px;
        font-size: 13px;
        border: 1px solid transparent;
    }

    .um-alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    .um-alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .um-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    /* Main table card */
    .um-panel {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .035);
    }

    .um-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 21px 23px;
        border-bottom: 1px solid #edf1f6;
    }

    .um-panel-title h3 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 750;
    }

    .um-panel-title p {
        margin: 5px 0 0;
        color: #94a3b8;
        font-size: 12px;
    }

    .um-total-label {
        padding: 7px 12px;
        color: #2563eb;
        background: #eff6ff;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .um-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .um-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .um-table thead {
        background: #f8fafc;
    }

    .um-table th {
        padding: 14px 20px;
        color: #8290a5;
        font-size: 10px;
        font-weight: 750;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .07em;
        white-space: nowrap;
        border-bottom: 1px solid #edf1f6;
    }

    .um-table td {
        padding: 15px 20px;
        color: #526176;
        font-size: 12px;
        border-bottom: 1px solid #f0f3f7;
        vertical-align: middle;
    }

    .um-table tbody tr {
        transition: background .15s ease;
    }

    .um-table tbody tr:hover {
        background: #f8fbff;
    }

    .um-table tbody tr:last-child td {
        border-bottom: none;
    }

    .um-number {
        color: #a0aabd !important;
        font-weight: 650;
    }

    /* User identity */
    .um-identity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .um-avatar {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: #2563eb;
        background: linear-gradient(135deg, #e0ecff, #eff6ff);
        font-size: 13px;
        font-weight: 800;
    }

    .um-identity-name {
        color: #24334d;
        font-size: 12px;
        font-weight: 750;
    }

    .um-identity-caption {
        display: block;
        margin-top: 4px;
        color: #9aa6b7;
        font-size: 10px;
    }

    .um-email {
        color: #64748b;
        white-space: nowrap;
    }

    /* Role and status */
    .um-role {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        color: #3158a5;
        background: #edf4ff;
        border: 1px solid #dce9ff;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 750;
    }

    .um-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 750;
    }

    .um-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .um-status-active {
        color: #16834b;
        background: #eaf8f0;
    }

    .um-status-inactive {
        color: #c24141;
        background: #fff0f0;
    }

    .um-date {
        color: #718096;
        white-space: nowrap;
    }

    /* Actions */
    .um-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .um-actions form {
        margin: 0;
    }

    .um-action {
        width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
        font-size: 14px;
    }

    .um-action-edit {
        color: #2563eb;
        background: #eff6ff;
    }

    .um-action-edit:hover {
        color: white;
        background: #2563eb;
    }

    .um-action-delete {
        color: #dc4545;
        background: #fff0f0;
    }

    .um-action-delete:hover {
        color: white;
        background: #dc4545;
    }

    .um-empty {
        padding: 48px 15px !important;
        text-align: center;
    }

    .um-empty-icon {
        display: block;
        margin-bottom: 10px;
        color: #cbd5e1;
        font-size: 32px;
    }

    .um-empty strong {
        display: block;
        color: #64748b;
        font-size: 13px;
    }

    .um-empty span {
        display: block;
        margin-top: 5px;
        color: #a0aabd;
        font-size: 11px;
    }

    .um-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf1f6;
    }

    .um-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 900px) {
        .um-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .um-heading {
            align-items: flex-start;
        }

        .um-heading h2 {
            font-size: 19px;
        }

        .um-add-btn {
            width: 100%;
        }

        .um-stats {
            grid-template-columns: 1fr;
            gap: 11px;
        }

        .um-stat {
            min-height: 85px;
            padding: 15px;
        }

        .um-panel-header {
            padding: 17px;
        }

        .um-pagination {
            padding: 14px;
        }
    }

```css
.um-page {
    color: #1e293b;
}

/* Header */
.um-heading-icon {
    color: #1d4ed8;
    background: #dbeafe;
}

.um-heading h2 {
    color: #172554;
}

.um-heading p {
    color: #64748b;
}

.um-add-btn {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    box-shadow: 0 5px 14px rgba(37, 99, 235, .25);
}

.um-add-btn:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    color: #fff;
}

/* Summary cards */
.um-stat {
    background: #fff;
    border: 1px solid #dce7f5;
    box-shadow: 0 5px 16px rgba(30, 64, 175, .06);
}

.um-stat-info small {
    color: #64748b;
}

.um-stat-info strong {
    color: #172554;
}

/* Alerts */
.um-alert-success {
    color: #166534;
    background: #dcfce7;
    border-color: #86efac;
}

.um-alert-danger {
    color: #991b1b;
    background: #fee2e2;
    border-color: #fca5a5;
}

/* Table panel */
.um-panel {
    background: #fff;
    border: 1px solid #dce7f5;
    box-shadow: 0 5px 18px rgba(30, 64, 175, .055);
}

.um-panel-header {
    border-bottom: 1px solid #e2e8f0;
}

.um-panel-title h3 {
    color: #172554;
}

.um-panel-title p {
    color: #64748b;
}

.um-total-label {
    color: #1d4ed8;
    background: #dbeafe;
}

/* Table */
.um-table thead {
    background: #eff6ff;
}

.um-table th {
    color: #475569;
    border-bottom: 1px solid #dbeafe;
}

.um-table td {
    color: #334155;
    border-bottom: 1px solid #edf2f7;
}

.um-table tbody tr:hover {
    background: #f0f7ff;
}

.um-number {
    color: #64748b !important;
}

/* User identity */
.um-avatar {
    color: #1d4ed8;
    background: linear-gradient(135deg, #bfdbfe, #dbeafe);
}

.um-identity-name {
    color: #172554;
}

.um-identity-caption {
    color: #64748b;
}

.um-email {
    color: #475569;
}

/* Role */
.um-role {
    color: #1d4ed8;
    background: #dbeafe;
    border: 1px solid #bfdbfe;
}

/* Status */
.um-status-active {
    color: #15803d;
    background: #dcfce7;
}

.um-status-inactive {
    color: #b91c1c;
    background: #fee2e2;
}

/* Action buttons */
.um-action-edit {
    color: #1d4ed8;
    background: #dbeafe;
}

.um-action-edit:hover {
    color: #fff;
    background: #2563eb;
}

.um-action-delete {
    color: #dc2626;
    background: #fee2e2;
}

.um-action-delete:hover {
    color: #fff;
    background: #dc2626;
}

/* Empty state */
.um-empty-icon {
    color: #93c5fd;
}

.um-empty strong {
    color: #334155;
}

.um-empty span {
    color: #64748b;
}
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
/* Pagination */
.um-pagination {
    border-top: 1px solid #e2e8f0;
}
</style>

<div class="um-page">

    {{-- PAGE HEADER --}}
    <div class="um-heading">
        <div class="um-heading-left">
            <div class="um-heading-icon">♙</div>

            <div>
                <h2>Manajemen Pengguna</h2>
                <p>Kelola akun, informasi, dan hak akses pengguna ERP Sukacita.</p>
            </div>
        </div>

        <a href="{{ route('users.create') }}" class="um-add-btn">
            <span>+</span>
            Tambah Pengguna
        </a>
    </div>

    {{-- NOTIFICATIONS --}}
    @if (session('success'))
        <div class="um-alert um-alert-success">
            ✓ &nbsp; {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="um-alert um-alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="um-alert um-alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY --}}
    <div class="um-stats">

        <div class="um-stat" style="--accent:#2563eb; --soft:#eaf2ff;">
            <div class="um-stat-icon">♙</div>
            <div class="um-stat-info">
                <small>Total Pengguna</small>
                <strong>{{ $totalUsers }}</strong>
            </div>
        </div>

        <div class="um-stat" style="--accent:#16a34a; --soft:#eaf8f0;">
            <div class="um-stat-icon">✓</div>
            <div class="um-stat-info">
                <small>Pengguna Aktif</small>
                <strong>{{ $activeUsers }}</strong>
            </div>
        </div>

        <div class="um-stat" style="--accent:#dc4545; --soft:#fff0f0;">
            <div class="um-stat-icon">◷</div>
            <div class="um-stat-info">
                <small>Pengguna Nonaktif</small>
                <strong>{{ $inactiveUsers }}</strong>
            </div>
        </div>

    </div>

    {{-- USER TABLE --}}
    <div class="um-panel">

        <div class="um-panel-header">
            <div class="um-panel-title">
                <h3>Daftar Pengguna</h3>
                <p>Informasi akun dan pengaturan hak akses sistem.</p>
            </div>

            <span class="um-total-label">
                {{ $totalUsers }} Pengguna
            </span>
        </div>

        <div class="um-table-wrap">
            <table class="um-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th>Hak Akses</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td class="um-number">
                                {{ $users->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="um-identity">
                                    <div class="um-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="um-identity-name">
                                            {{ $user->name }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="um-email">
                                {{ $user->email }}
                            </td>

                            <td>
                                <span class="um-role">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                @if ($user->is_active)
                                    <span class="um-status um-status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="um-status um-status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="um-date">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <div class="product-actions um-actions">

                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="product-action-btn product-edit-btn"
                                       title="Edit pengguna">
                                        ✎ Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="product-action-btn product-delete-btn"
                                                    title="Hapus pengguna">
                                                🗑
                                                Delete
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="um-empty">
                                <span class="um-empty-icon">♙</span>
                                <strong>Belum Ada Pengguna</strong>
                                <span>Tambahkan akun pengguna untuk mulai mengelola akses ERP.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="um-pagination">
                {{ $users->links() }}
            </div>
        @endif

    </div>

</div>

@endsection



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;650;700&display=swap" rel="stylesheet">

    <title>@yield('title', 'ERP Sukacita')</title>

    <style>
        :root {
            --navy: #172033;
            --navy-light: #263650;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-soft: #eff6ff;
            --background: #f5f7fb;
            --surface: #ffffff;
            --text: #172033;
            --muted: #64748b;
            --border: #e2e8f0;
            --success: #16a36a;
            --warning: #e9a008;
            --danger: #dc4c4c;
            --sidebar-width: 255px;
            --sidebar-collapsed: 78px;
            --transition: .25s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
        }

        body.sidebar-open {
            overflow: hidden;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =========================
           SIDEBAR
        ========================= */

.sidebar {
    width: var(--sidebar-width);
    height: 100vh;
    background: linear-gradient(
        180deg,
        #172033 0%,
        #1e3a5f 50%,
        #173b65 100%
    );
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 22px 15px;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 1000;
    transition: width var(--transition), transform var(--transition);
    scrollbar-width: thin;
    scrollbar-color: #64748b transparent;
}
.menu a:hover {
    background: rgba(96, 165, 250, .15);
    color: white;
}
.menu a.active {
    background: linear-gradient(
        90deg,
        #2563eb,
        #3b82f6
    );
    color: white;
    font-weight: 650;
    box-shadow: 0 4px 14px rgba(37, 99, 235, .25);
}

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 55px;
            padding: 0 9px 20px;
            border-bottom: 1px solid #303b50;
            margin-bottom: 20px;
            white-space: nowrap;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .5px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .25);
        }

        .brand-name {
            font-size: 15px;
            font-weight: 750;
            letter-spacing: .4px;
            line-height: 1.4;
            opacity: 1;
            transition: opacity var(--transition);
        }

        .brand-subtitle {
            display: block;
            color: #94a3b8;
            font-size: 10px;
            margin-top: 3px;
            font-weight: 400;
        }

        .menu-title {
            color: #8994a8;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 24px 11px 10px;
            text-transform: uppercase;
            white-space: nowrap;
            transition: opacity var(--transition);
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 43px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            position: relative;
            transition: background var(--transition), color var(--transition);
        }

        .menu a:hover {
            background: var(--navy-light);
            color: white;
        }

        .menu a.active {
            background: var(--primary);
            color: white;
            font-weight: 650;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
        }

        .menu a.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 5px 5px 0;
            background: white;
        }

        .menu-icon {
            width: 21px;
            min-width: 21px;
            text-align: center;
            font-size: 16px;
            line-height: 1;
        }

        .menu-label {
            opacity: 1;
            transition: opacity var(--transition);
        }

        /* =========================
           SIDEBAR COLLAPSED
        ========================= */

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed);
            padding-left: 11px;
            padding-right: 11px;
        }

        body.sidebar-collapsed .brand {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .brand-name,
        body.sidebar-collapsed .menu-title {
            display: none;
        }

        body.sidebar-collapsed .menu a {
            justify-content: center;
            padding-left: 5px;
            padding-right: 5px;
        }

        body.sidebar-collapsed .menu-label {
            display: none;
        }

        body.sidebar-collapsed .menu-icon {
            font-size: 18px;
        }

        body.sidebar-collapsed .main {
            margin-left: var(--sidebar-collapsed);
        }

        /* =========================
           SIDEBAR OVERLAY
        ========================= */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .48);
            z-index: 999;
            opacity: 0;
            transition: opacity var(--transition);
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 25px 30px;
            transition: margin-left var(--transition);
            min-width: 0;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 0;
        }

        .topbar-heading {
            min-width: 0;
        }

        .topbar h2 {
            font-size: 21px;
            font-weight: 700;
            color: var(--navy);
            line-height: 1.35;
        }

        .topbar-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 4px;
        }

        .btn-menu-toggle {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--navy);
            font-size: 19px;
            transition: .2s;
        }

        .btn-menu-toggle:hover {
            background: var(--primary-soft);
            color: var(--primary);
            border-color: #bfdbfe;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 7px 11px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: white;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 750;
            text-transform: uppercase;
        }

        .user-info {
            font-size: 11px;
            color: var(--muted);
            line-height: 1.5;
        }

        .user-info strong {
            display: block;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .user-role {
            display: inline-block;
            margin-top: 2px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 650;
            text-transform: capitalize;
        }

        .logout-form {
            margin: 0;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #fff1f2;
            color: #dc2626;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #fecdd3;
            cursor: pointer;
            font-size: 12px;
            font-weight: 650;
            transition: .2s;
        }

        .btn-logout:hover {
            background: #dc2626;
            color: white;
            border-color: #dc2626;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            background: var(--surface);
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
            min-width: 0;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 23px;
            flex-wrap: wrap;
        }

        .content-header h3 {
            font-size: 18px;
            color: var(--navy);
        }

        .content-header p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        /* =========================
           BUTTONS
        ========================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: transform .2s, background .2s, box-shadow .2s;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .18);
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #edf0f4;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        td {
            color: #475569;
            vertical-align: middle;
        }

        tbody tr {
            transition: background .18s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        /* =========================
           FORM
        ========================= */

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
            color: #334155;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #dce1e8;
            border-radius: 8px;
            font-size: 13px;
            color: #334155;
            background: white;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .form-group input:disabled,
        .form-group select:disabled,
        .form-group textarea:disabled {
            background: #f1f5f9;
            cursor: not-allowed;
        }

        /* =========================
           ALERT
        ========================= */

        .alert {
            position: relative;
            padding: 13px 42px 13px 15px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
            line-height: 1.6;
            animation: alertIn .25s ease;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .alert-info {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .alert-close {
            position: absolute;
            top: 8px;
            right: 10px;
            width: 27px;
            height: 27px;
            border: none;
            border-radius: 6px;
            background: transparent;
            color: currentColor;
            font-size: 18px;
            line-height: 1;
            opacity: .7;
        }

        .alert-close:hover {
            background: rgba(0, 0, 0, .07);
            opacity: 1;
        }

        .alert.is-hiding {
            opacity: 0;
            transform: translateY(-5px);
            transition: .2s ease;
        }

        @keyframes alertIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* =========================
           PAGINATION
        ========================= */

        .pagination {
            margin-top: 20px;
            overflow-x: auto;
        }

        /* =========================
           SCROLLBAR
        ========================= */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* =========================
           RESPONSIVE TABLET
        ========================= */

        @media (max-width: 1000px) {
            .main {
                padding: 22px;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .content {
                padding: 21px;
            }
        }

        /* =========================
           RESPONSIVE MOBILE
        ========================= */

        @media (max-width: 768px) {
            .sidebar {
                width: var(--sidebar-width);
                transform: translateX(-100%);
                padding: 20px 15px;
                box-shadow: 8px 0 25px rgba(15, 23, 42, .12);
            }

            body.sidebar-open .sidebar {
                transform: translateX(0);
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
                opacity: 1;
            }

            body.sidebar-collapsed .sidebar {
                width: var(--sidebar-width);
            }

            body.sidebar-collapsed .brand {
                justify-content: flex-start;
                padding-left: 9px;
                padding-right: 9px;
            }

            body.sidebar-collapsed .brand-name,
            body.sidebar-collapsed .menu-title {
                display: block;
            }

            body.sidebar-collapsed .menu a {
                justify-content: flex-start;
                padding-left: 12px;
                padding-right: 12px;
            }

            body.sidebar-collapsed .menu-label {
                display: inline;
            }

            body.sidebar-collapsed .menu-icon {
                font-size: 16px;
            }

            body.sidebar-collapsed .main,
            .main {
                margin-left: 0;
                padding: 17px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: row;
                gap: 12px;
            }

            .topbar-left {
                gap: 10px;
            }

            .topbar h2 {
                font-size: 17px;
            }

            .topbar-subtitle {
                font-size: 11px;
            }

            .topbar-right {
                gap: 9px;
            }

            .user-profile {
                padding: 5px;
                border: none;
                background: transparent;
            }

            .user-avatar {
                width: 34px;
                height: 34px;
            }

            .user-info {
                display: none;
            }

            .btn-logout {
                padding: 9px 10px;
                font-size: 11px;
            }

            .content {
                padding: 17px;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            .main {
                padding: 12px;
            }

            .topbar {
                margin-bottom: 18px;
                padding-bottom: 14px;
            }

            .topbar h2 {
                font-size: 15px;
            }

            .topbar-subtitle {
                display: none;
            }

            .btn-menu-toggle {
                width: 35px;
                height: 35px;
            }

            .content {
                padding: 14px;
                border-radius: 10px;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn {
                padding: 9px 11px;
            }

            th, td {
                padding: 11px 10px;
                font-size: 12px;
            }
        }

        /* =========================
           REDUCED MOTION
        ========================= */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }


/* =========================================================
   REALTIME CLOCK
   ========================================================= */
/* REALTIME CLOCK */
.realtime-clock {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 51px;
    padding: 6px 13px;
    background: #0077ff;
    border-radius: 10px;
}

.clock-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    color: #0077ff;
    background: #ffffff;
    border-radius: 8px;
    font-size: 20px;
    font-weight: bold;
}

.clock-info {
    display: flex;
    flex-direction: column;
    line-height: 1.4;
}

.clock-label {
    color: #BFDBFE;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 0.5px;
}

.clock-info strong {
    color: white;
    font-size: 13px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .realtime-clock {
        height: 45px;
        padding: 5px 9px;
        gap: 7px;
    }

    .clock-icon {
        width: 31px;
        height: 31px;
        font-size: 17px;
    }

    .clock-label {
        font-size: 8px;
    }

    .clock-info strong {
        font-size: 11px;
    }
}

@media (max-width: 480px) {
    .realtime-clock {
        height: 39px;
        padding: 4px 7px;
    }

    .clock-icon {
        width: 29px;
        height: 29px;
        font-size: 15px;
    }

    .clock-label {
        font-size: 7px;
    }

    .clock-info strong {
        font-size: 10px;
    }
}

/* NOTIFICATION CENTER */
.notification-wrapper {
    position: relative;
}

.notification-button {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 51px;
    height: 51px;
    background: #EFF6FF;
    color: #173B65;
    border: 1px solid #DBEAFE;
    border-radius: 10px;
    cursor: pointer;
    font-size: 23px;
}

.notification-button:hover {
    background: #DBEAFE;
}

.notification-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #DC4C4C;
    color: white;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.notification-dropdown {
    display: none;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    width: 350px;
    background: white;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    z-index: 1000;
}

.notification-dropdown.show {
    display: block;
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px;
    border-bottom: 1px solid #E2E8F0;
    gap: 10px;
}

.notification-header div {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.notification-header strong {
    font-size: 14px;
    color: #172033;
}

.notification-header span {
    font-size: 11px;
    color: #64748B;
}

.notification-read-all {
    border: none;
    background: none;
    color: #2563EB;
    font-size: 11px;
    cursor: pointer;
}

.notification-list {
    max-height: 350px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    width: 100%;
    padding: 13px 15px;
    border: none;
    border-bottom: 1px solid #F1F5F9;
    background: white;
    text-align: left;
    cursor: pointer;
}

.notification-item:hover {
    background: #F8FAFC;
}

.notification-item.unread {
    background: #EFF6FF;
}

.notification-item-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #DBEAFE;
    color: #2563EB;
    font-weight: bold;
}

.notification-item-icon.warning {
    background: #FEF3C7;
    color: #D69E00;
}

.notification-item-icon.danger {
    background: #FEE2E2;
    color: #DC4C4C;
}

.notification-item-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    flex: 1;
}

.notification-item-content strong {
    font-size: 12px;
    color: #172033;
}

.notification-item-content span {
    font-size: 11px;
    color: #64748B;
    line-height: 1.5;
}

.notification-item-content small {
    font-size: 10px;
    color: #94A3B8;
}

.notification-unread-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    margin-top: 5px;
    background: #2563EB;
    border-radius: 50%;
}

.notification-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    padding: 30px 15px;
    color: #64748B;
}

.notification-empty span {
    font-size: 25px;
}

.notification-empty strong {
    font-size: 13px;
}

.notification-empty small {
    font-size: 11px;
}

.notification-footer {
    display: block;
    padding: 13px;
    text-align: center;
    color: #2563EB;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    border-top: 1px solid #E2E8F0;
}

.notification-footer:hover {
    background: #F8FAFC;
}

@media (max-width: 480px) {
    .notification-button {
        width: 39px;
        height: 39px;
        font-size: 19px;
    }

    .notification-dropdown {
        position: fixed;
        top: 75px;
        right: 10px;
        left: 10px;
        width: auto;
    }
}
    </style>
</head>

<script>

document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('notificationToggle');
    const dropdown = document.getElementById('notificationDropdown');

    if (!toggle || !dropdown) return;

    toggle.addEventListener('click', function (event) {
        event.stopPropagation();
        dropdown.classList.toggle('show');
    });

    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target) && !toggle.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const clock = document.getElementById('realtimeClock');

    if (!clock) return;

    function updateClock() {
        const now = new Date();

        clock.textContent = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        }).format(now);
    }

    updateClock();
    setInterval(updateClock, 1000);
});
</script>

<body>

    @php
        $role = Auth::user()->role;
        $userName = Auth::user()->name;
        $userInitial = mb_substr($userName, 0, 1);
    @endphp

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-logo">ERP</div>

            <div class="brand-name">
                SUKACITA ERP
                <span class="brand-subtitle">Business Management System</span>
            </div>
        </div>

        <div class="menu">

            {{-- DASHBOARD: SEMUA ROLE --}}
            <a href="{{ route('dashboard') }}"
               title="Dashboard BI"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span class="menu-label">Dashboard BI</span>
            </a>

            {{-- MASTER DATA --}}
            <div class="menu-title">Master Data</div>

            {{-- USER MANAGEMENT: MANAGER --}}
            @if ($role === 'manager')
                <a href="{{ route('users.index') }}"
                   title="User Management"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span class="menu-icon">♙</span>
                    <span class="menu-label">User Management</span>
                </a>
            @endif

            {{-- CUSTOMER --}}
            @if (in_array($role, ['admin', 'sales', 'manager']))
                <a href="{{ route('customers.index') }}"
                   title="Customer"
                   class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <span class="menu-icon">♧</span>
                    <span class="menu-label">Customer</span>
                </a>
            @endif

            {{-- SUPPLIER --}}
            @if (in_array($role, ['admin', 'purchasing', 'manager']))
                <a href="{{ route('suppliers.index') }}"
                   title="Supplier"
                   class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <span class="menu-icon">♢</span>
                    <span class="menu-label">Supplier</span>
                </a>
            @endif

            {{-- PRODUCT: SEMUA ROLE --}}
            <a href="{{ route('products.index') }}"
               title="Product"
               class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>
                <span class="menu-label">Product</span>
            </a>

            {{-- INVENTORY: SEMUA ROLE --}}
            <a href="{{ route('inventories.index') }}"
               title="Inventory"
               class="{{ request()->routeIs('inventories.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span class="menu-label">Inventory</span>
            </a>

            {{-- TRANSAKSI --}}
            <div class="menu-title">Transaksi</div>

            {{-- PURCHASE REQUEST --}}
            @if (in_array($role, ['admin', 'purchasing', 'warehouse', 'manager']))
                <a href="{{ route('purchase-requests.index') }}"
                   title="Purchase Request"
                   class="{{ request()->routeIs('purchase-requests.*') ? 'active' : '' }}">
                    <span class="menu-icon">▧</span>
                    <span class="menu-label">Purchase Request</span>
                </a>
            @endif

            {{-- PURCHASE ORDER --}}
            @if (in_array($role, ['admin', 'purchasing', 'warehouse', 'manager']))
                <a href="{{ route('purchase-orders.index') }}"
                   title="Purchase Order"
                   class="{{ request()->routeIs('purchase-orders.*') ? 'active' : '' }}">
                    <span class="menu-icon">▤</span>
                    <span class="menu-label">Purchase Order</span>
                </a>
            @endif

            {{-- SALES ORDER --}}
            @if (in_array($role, ['admin', 'sales', 'warehouse', 'manager']))
                <a href="{{ route('sales-orders.index') }}"
                   title="Sales Order"
                   class="{{ request()->routeIs('sales-orders.*') ? 'active' : '' }}">
                    <span class="menu-icon">▣</span>
                    <span class="menu-label">Sales Order</span>
                </a>
            @endif

            {{-- GOODS RECEIPT --}}
            @if (in_array($role, ['admin', 'purchasing', 'warehouse', 'manager']))
                <a href="{{ route('goods-receipts.index') }}"
                   title="Goods Receipt"
                   class="{{ request()->routeIs('goods-receipts.*') ? 'active' : '' }}">
                    <span class="menu-icon">↓</span>
                    <span class="menu-label">Goods Receipt</span>
                </a>
            @endif

            {{-- GOODS ISSUE --}}
            @if (in_array($role, ['admin', 'warehouse', 'manager']))
                <a href="{{ route('goods-issues.index') }}"
                   title="Goods Issue"
                   class="{{ request()->routeIs('goods-issues.*') ? 'active' : '' }}">
                    <span class="menu-icon">↑</span>
                    <span class="menu-label">Goods Issue</span>
                </a>
            @endif

            {{-- INVOICE --}}
            @if (in_array($role, ['admin', 'sales', 'manager']))
                <a href="{{ route('invoices.index') }}"
                   title="Invoice"
                   class="{{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <span class="menu-icon">▤</span>
                    <span class="menu-label">Invoice</span>
                </a>
            @endif

        </div>
    </aside>

    {{-- OVERLAY UNTUK MOBILE --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- MAIN --}}
    <main class="main">

        {{-- TOPBAR --}}
        <header class="topbar">

            <div class="topbar-left">

                <button type="button"
                        class="btn-menu-toggle"
                        id="sidebarToggle"
                        aria-label="Buka atau tutup menu"
                        aria-controls="sidebar"
                        aria-expanded="true">
                    ☰
                </button>

                <div class="topbar-heading">
                    <h2>@yield('page-heading', 'Dashboard')</h2>
                    <p class="topbar-subtitle">
                        ERP PT Sukacita Kokoh Bersama
                    </p>
                </div>

            </div>

            <div class="topbar-right">


                {{-- NOTIFICATION CENTER --}}
<div class="notification-wrapper">
    <button type="button" class="notification-button" id="notificationToggle">
        <span class="notification-icon">⩍</span>

        @if(auth()->user()->unreadNotifications->count() > 0)
            <span class="notification-badge">
                {{ auth()->user()->unreadNotifications->count() > 99
                    ? '99+'
                    : auth()->user()->unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-header">
            <div>
                <strong>Notifikasi</strong>
                <span>
                    {{ auth()->user()->unreadNotifications->count() }}
                    belum dibaca
                </span>
            </div>

            @if(auth()->user()->unreadNotifications->count() > 0)
                <form action="{{ route('notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="notification-read-all">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="notification-list">
            @forelse(auth()->user()->notifications()->latest()->limit(5)->get() as $notification)
                <form
                    action="{{ route('notifications.read', $notification->id) }}"
                    method="POST"
                >
                    @csrf

                    <button type="submit"
                        class="notification-item {{ $notification->read_at ? '' : 'unread' }}">

                        <span class="notification-item-icon {{ $notification->data['severity'] ?? 'info' }}">
                            @if(($notification->data['severity'] ?? '') === 'danger')
                                !
                            @else
                                i
                            @endif
                        </span>

                        <span class="notification-item-content">
                            <strong>
                                {{ $notification->data['title'] ?? 'Notifikasi' }}
                            </strong>

                            <span>
                                {{ $notification->data['message'] ?? '' }}
                            </span>

                            <small>
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </span>

                        @if(!$notification->read_at)
                            <span class="notification-unread-dot"></span>
                        @endif
                    </button>
                </form>
            @empty
                <div class="notification-empty">
                    <span>⩍</span>
                    <strong>Belum ada notifikasi</strong>
                    <small>Notifikasi terbaru akan muncul di sini.</small>
                </div>
            @endforelse
        </div>

        <a href="{{ route('notifications.index') }}" class="notification-footer">
            Lihat semua notifikasi
        </a>
    </div>
</div>
        {{-- REALTIME CLOCK --}}
    <div class="realtime-clock">
        <div class="clock-icon">
            ◷
        </div>

        <div class="clock-info">
            <span class="clock-label">TIME NOW</span>
            <strong id="realtimeClock">00:00:00</strong>
        </div>
    </div>

    {{-- USER PROFILE --}}
    <div class="user-profile">
        <div class="user-avatar">
            {{ $userInitial }}
        </div>

        <div class="user-info">
            <strong>{{ $userName }}</strong>
            <span class="user-role">
                {{ ucfirst($role) }}
            </span>
        </div>
    </div>

    <form action="{{ route('logout') }}"
          method="POST"
          class="logout-form"
          onsubmit="return confirm('Apakah Anda yakin ingin logout?')">

        @csrf

        <button type="submit" class="btn-logout">
            <span>↪</span>
            Logout
        </button>

    </form>

</div>

        </header>

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const body = document.body;
            const sidebar = document.getElementById('sidebar');
            const toggleButton = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            const mobileQuery = window.matchMedia('(max-width: 768px)');

            /*
             * SIDEBAR STATE
             * Desktop: expanded / collapsed
             * Mobile: open / closed drawer
             */

            function updateToggleState() {
                const isMobile = mobileQuery.matches;

                if (isMobile) {
                    toggleButton.setAttribute(
                        'aria-expanded',
                        body.classList.contains('sidebar-open') ? 'true' : 'false'
                    );
                } else {
                    toggleButton.setAttribute(
                        'aria-expanded',
                        body.classList.contains('sidebar-collapsed') ? 'false' : 'true'
                    );
                }
            }

            function openMobileSidebar() {
                body.classList.add('sidebar-open');
                updateToggleState();
            }

            function closeMobileSidebar() {
                body.classList.remove('sidebar-open');
                updateToggleState();
            }

            function toggleSidebar() {
                if (mobileQuery.matches) {
                    body.classList.toggle('sidebar-open');
                } else {
                    body.classList.toggle('sidebar-collapsed');

                    try {
                        localStorage.setItem(
                            'erp-sidebar-collapsed',
                            body.classList.contains('sidebar-collapsed') ? 'true' : 'false'
                        );
                    } catch (error) {
                        // Sidebar tetap berfungsi meskipun penyimpanan browser tidak tersedia.
                    }
                }

                updateToggleState();
            }

            // Pulihkan preferensi sidebar desktop.
            try {
                const savedState = localStorage.getItem('erp-sidebar-collapsed');

                if (savedState === 'true' && !mobileQuery.matches) {
                    body.classList.add('sidebar-collapsed');
                }
            } catch (error) {
                // Gunakan tampilan default jika localStorage tidak tersedia.
            }

            toggleButton.addEventListener('click', toggleSidebar);

            // Tutup drawer ketika area gelap di luar sidebar diklik.
            overlay.addEventListener('click', closeMobileSidebar);

            // Tutup drawer setelah menu dipilih pada perangkat mobile.
            sidebar.querySelectorAll('.menu a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (mobileQuery.matches) {
                        closeMobileSidebar();
                    }
                });
            });

            // Menyesuaikan tampilan saat ukuran layar berubah.
            function handleScreenChange() {
                body.classList.remove('sidebar-open');
                updateToggleState();
            }

            if (mobileQuery.addEventListener) {
                mobileQuery.addEventListener('change', handleScreenChange);
            } else {
                mobileQuery.addListener(handleScreenChange);
            }

            updateToggleState();

            /*
             * ALERT DISMISS
             * Menambahkan tombol tutup pada alert yang sudah ada.
             * Tidak mengubah session flash atau validasi Laravel.
             */

            document.querySelectorAll('.alert').forEach(function (alert) {

                if (!alert.querySelector('.alert-close')) {
                    const closeButton = document.createElement('button');

                    closeButton.type = 'button';
                    closeButton.className = 'alert-close';
                    closeButton.setAttribute('aria-label', 'Tutup notifikasi');
                    closeButton.innerHTML = '&times;';

                    closeButton.addEventListener('click', function () {
                        dismissAlert(alert);
                    });

                    alert.appendChild(closeButton);
                }

            });

            function dismissAlert(alert) {
                alert.classList.add('is-hiding');

                setTimeout(function () {
                    alert.remove();
                }, 200);
            }

        });
    </script>

</body>
</html>

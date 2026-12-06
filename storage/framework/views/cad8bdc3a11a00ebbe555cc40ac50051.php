<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Admin UKM-IT COS</title>
    
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/logo.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/logo.png')); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300..800;1,9..40,300..800&family=DM+Serif+Display:ital@0;1&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Navy */
            --navy-950: #040E2A;
            --navy-900: #071A52;
            --navy-800: #0B236B;
            --navy-700: #0D2B85;
            /* Blue */
            --blue-600: #1E88E5;
            --blue-700: #1565C0;
            /* Gray */
            --gray-50:  #F5F7FA;
            --gray-100: #F1F5F9;
            --gray-200: #E2E8F0;
            --gray-300: #CBD5E1;
            --gray-400: #94A3B8;
            --gray-500: #64748B;
            --gray-600: #255dadff;
            --gray-700: #334155;
            --gray-800: #1E293B;
            --gray-900: #111827;
            /* Basic */
            --white:    #FFFFFF;
            
            /* Semantic */
            --bg-body: var(--gray-50);
            --border-color: var(--gray-200);
            --text-primary: var(--gray-900);
            --text-secondary: var(--gray-500);
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-body);
            color: var(--text-primary);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            font-size: 14px;
            overflow-x: hidden;
            width: 100%;
            position: relative;
        }

        /* ──── SIDEBAR ──── */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0F1F4D;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 50;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(4, 14, 42, 0.6);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 45;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }
        
        .sidebar-brand {
            padding: 20px 18px 18px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: #0F1F4D;
        }
        
        .sidebar-brand-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1;
        }
        
        .brand-tile {
            width: 44px;
            height: 44px;
            background: #FFFFFF;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18), 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 6px;
        }
        
        .brand-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        
        .brand-text-wrap {
            display: flex;
            flex-direction: column;
            min-width: 0;
            flex: 1;
        }
        
        .brand-text-name {
            font-size: 14px;
            font-weight: 600;
            color: #FFFFFF;
            line-height: 1.25;
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .brand-text-sub {
            font-size: 11px;
            color: #94A3B8;
            margin-top: 2px;
            line-height: 1.2;
            font-weight: 400;
            letter-spacing: 0.01em;
        }

        .sidebar-nav {
            flex: 1;
            padding: 18px 14px 24px 14px;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }
        
        .nav-section-label {
            padding: 0 12px;
            font-size: 11px;
            font-weight: 600;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            margin-top: 24px;
        }
        .nav-section-label:first-child { margin-top: 0; }
        
        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #94A3B8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }
        
        .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; stroke: currentColor; stroke-width: 1.8; fill: none; }
        
        .nav-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: var(--white);
        }
        
        .nav-item.active {
            background: #2563EB;
            color: var(--white);
            font-weight: 600;
        }
        .nav-item.active svg { stroke: var(--white); }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* ──── MAIN CONTENT ──── */
        .main-wrapper {
            flex: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
        }
        
        .topbar {
            height: 64px;
            background: #E2E8F0;
            border-bottom: 1px solid #CBD5E1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 40;
            width: 100%;
        }
        
        .topbar-left { display: flex; align-items: center; gap: 16px; min-width: 0; flex: 1; }
        .topbar-right { display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
        
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            padding: 6px;
            border-radius: 6px;
            line-height: 0;
        }
        .mobile-toggle:hover {
            background: rgba(0, 0, 0, 0.06);
            color: #0F1F4D;
        }

        .mobile-close {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--white);
            padding: 6px;
            border-radius: 6px;
            line-height: 0;
        }
        .mobile-close:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .topbar-title {
            font-family: 'DM Serif Display', 'Playfair Display', Georgia, serif;
            font-size: 20px;
            font-weight: 600;
            color: #0F1F4D;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            letter-spacing: -0.01em;
        }
        
        .topbar-breadcrumb {
            font-size: 13px;
            color: #64748B;
            margin-left: 16px;
            padding-left: 16px;
            border-left: 1px solid #CBD5E1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            transition: background 0.15s ease;
        }
        .user-dropdown-toggle:hover {
            background: rgba(0, 0, 0, 0.05);
        }
        
        .user-avatar-sm {
            width: 32px; height: 32px;
            background: #0F1F4D;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: #FFFFFF;
            flex-shrink: 0;
        }
        
        .user-name-sm { font-size: 13px; font-weight: 600; color: #0F1F4D; }
        .user-role-sm { font-size: 11px; color: #64748B; }
        
        .page-content {
            flex: 1;
            padding: 32px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        /* ──── COMPONENTS ──── */
        
        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; }
        
        .alert-success {
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            color: #065F46;
        }
        .alert-success svg { stroke: #10B981; }
        
        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            color: #991B1B;
        }
        .alert-error svg { stroke: #EF4444; }

        /* Card */
        .card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--navy-900);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(7, 26, 82, 0.08);
            margin-bottom: 24px;
            transition: box-shadow 0.2s ease;
        }
        .card:hover {
            box-shadow: 0 4px 16px rgba(7, 26, 82, 0.14);
        }
        
        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        
        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .card-body { padding: 24px; }
        .card-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border-color);
            background: var(--gray-50);
            border-radius: 0 0 12px 12px;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            height: 38px;
        }
        
        .btn-primary {
            background: #2563EB;
            color: var(--white);
            border-color: #2563EB;
        }
        .btn-primary:hover { background: #1D4ED8; border-color: #1D4ED8; }
        
        .btn-secondary {
            background: var(--white);
            border-color: var(--gray-300);
            color: var(--gray-700);
        }
        .btn-secondary:hover { background: var(--gray-50); border-color: var(--gray-400); color: var(--gray-900); }
        
        .btn-accent {
            background: var(--blue-600);
            color: var(--white);
        }
        .btn-accent:hover { background: var(--blue-700); }
        
        .btn-danger {
            background: var(--white);
            border-color: #FECACA;
            color: #DC2626;
        }
        .btn-danger:hover { background: #FEF2F2; border-color: #F87171; }
        
        .btn-warning {
            background: #FFFBEB;
            border-color: #FDE68A;
            color: #92400E;
        }
        .btn-warning:hover { background: #FEF3C7; border-color: #FCD34D; }
        
        .btn-sm { height: 32px; padding: 4px 12px; font-size: 12px; }
        .btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; }
        .btn-logout {
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            color: #94A3B8;
            border: 1px solid rgba(255, 255, 255, 0.12);
            font-weight: 500;
        }
        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
        }

        /* Table */
        .table-wrap, .table-responsive {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: inherit;
            margin-bottom: 0;
            position: relative;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        
        thead th {
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-500);
            border-bottom: 1px solid var(--border-color);
            background: var(--gray-50);
            text-transform: capitalize;
            white-space: nowrap;
        }
        
        tbody td {
            padding: 14px 20px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-color);
            color: var(--gray-800);
            vertical-align: middle;
        }
        
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .badge-blue { background: #EFF6FF; color: var(--blue-700); border: 1px solid #BFDBFE; }
        .badge-green { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }
        .badge-red { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .badge-gray { background: var(--gray-100); color: var(--gray-700); border: 1px solid var(--gray-200); }
        .badge-yellow { background: #FEFCE8; color: #A16207; border: 1px solid #FEF08A; }

        /* Forms */
        .form-group { margin-bottom: 20px; }
        
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }
        
        .form-control {
            width: 100%;
            height: 42px;
            padding: 8px 12px;
            background: var(--white);
            border: 1px solid rgba(37, 99, 235, 0.4);
            border-radius: 8px;
            color: #1e293b;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            outline: none;
        }

        .form-control:hover:not(:disabled):not([readonly]) {
            border-color: rgba(37, 99, 235, 0.6);
        }
        
        textarea.form-control {
            height: auto;
            min-height: 96px;
            padding: 12px;
            resize: vertical;
        }

        select.form-control {
            appearance: none;
            -webkit-appearance: none;
            padding-right: 36px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%232563eb' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px 16px;
            cursor: pointer;
        }
        
        .form-control:focus {
            border-color: #2563EB;
            border-width: 1.5px;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        
        .form-control::placeholder { color: #94a3b8; }
        .form-control.is-invalid { border-color: #DC2626; }
        .invalid-feedback { font-size: 12px; color: #DC2626; margin-top: 4px; font-weight: 500; }
        .form-text { font-size: 12px; color: var(--gray-500); margin-top: 4px; }

        /* Utilities */
        .flex { display: flex; }
        .flex-col { display: flex; flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .justify-end { justify-content: flex-end; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        .gap-4 { gap: 16px; }
        .gap-6 { gap: 24px; }
        .text-muted { color: var(--text-secondary); }
        .font-semibold { font-weight: 600; }
        .text-sm { font-size: 13px; }
        .text-xs { font-size: 12px; }
        
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; gap: 14px; }
        }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }

        /* Responsive Layout Grid Helpers */
        .member-profile-grid {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
            align-items: start;
        }
        .dashboard-main-grid {
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 20px;
            align-items: start;
        }

        /* Pagination */
        .pagination { display: flex; gap: 4px; justify-content: flex-end; flex-wrap: wrap; }
        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 6px;
            font-size: 13px;
            color: var(--gray-600);
            text-decoration: none;
            background: var(--white);
            border: 1px solid var(--gray-200);
        }
        .page-link:hover { background: var(--gray-50); color: var(--gray-900); }
        .page-link.active { background: var(--gray-100); border-color: var(--gray-300); color: var(--gray-900); font-weight: 600; }

        /* Stat Card */
        .stat-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--navy-900);
            border-radius: 12px;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(7, 26, 82, 0.08);
            min-width: 0;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }
        .stat-card:hover {
            box-shadow: 0 4px 16px rgba(7, 26, 82, 0.14);
            transform: translateY(-1px);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 10px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--navy-800);
        }
        .stat-icon svg { width: 24px; height: 24px; stroke-width: 1.5; }
        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.2;
            word-break: break-word;
        }
        .stat-label { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }

        /* Responsive Breakpoints */
        @media (max-width: 1024px) {
            .grid-3, .grid-4, .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .dashboard-main-grid { grid-template-columns: 1fr; }
            .member-profile-grid { grid-template-columns: 1fr; }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                height: 100vh;
                height: 100dvh;
                min-height: 100dvh;
                max-width: 82vw;
                box-shadow: 4px 0 24px rgba(0, 0, 0, 0.25);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-wrapper { margin-left: 0; }
            .mobile-toggle { display: inline-flex; }
            .mobile-close { display: inline-flex; }
            .topbar-breadcrumb { display: none; }
            .topbar {
                padding: 0 16px;
                height: 58px;
            }
            .topbar-title {
                font-size: 15px;
                max-width: 170px;
            }
            .user-dropdown-toggle .flex-col {
                display: none !important;
            }
            #notification-menu, #user-dropdown-menu {
                max-width: calc(100vw - 24px) !important;
            }
            .grid-2, .grid-3, .grid-4, .stats-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .member-profile-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .dashboard-main-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .page-content { padding: 16px; }
            .card-header {
                padding: 14px 16px;
                gap: 12px;
            }
            .card-body { padding: 16px; }
            .card-footer { padding: 12px 16px; }

            /* Mobile Table Behavior: Prevent column squishing */
            .table-wrap table, .table-responsive table {
                min-width: 620px;
            }
            .table-wrap td, .table-responsive td {
                padding: 12px 14px;
                font-size: 12.5px;
            }
        }

        /* Universal Mobile Card Layout System */
        .desktop-table-view {
            display: block;
        }
        .mobile-card-list {
            display: none;
            flex-direction: column;
            gap: 12px;
            padding: 14px 16px;
        }
        .mobile-data-card {
            background: #ffffff;
            border: 2px solid var(--navy-900);
            border-radius: 12px;
            padding: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .mobile-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
        .mobile-card-title {
            font-size: 14.5px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.4;
            word-break: break-word;
        }
        .mobile-card-body {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
        }
        .mobile-card-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
            border-bottom: 1px dashed #f1f5f9;
        }
        .mobile-card-row:last-child {
            border-bottom: none;
        }
        .mobile-card-label {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            flex-shrink: 0;
        }
        .mobile-card-value {
            font-size: 13px;
            color: var(--text-primary);
            font-weight: 500;
            text-align: right;
            word-break: break-word;
        }
        .mobile-card-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .mobile-card-actions .btn, .mobile-card-actions form {
            flex: 1 1 auto;
        }
        .mobile-card-actions .btn {
            width: 100%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 7px 12px;
            font-size: 12px;
            gap: 6px;
        }
        .mobile-card-empty {
            padding: 32px 16px;
            text-align: center;
            color: var(--text-secondary);
            font-size: 13.5px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px dashed var(--border-color);
        }

        @media (max-width: 768px) {
            .desktop-table-view {
                display: none !important;
            }
            .mobile-card-list {
                display: flex !important;
            }
            /* Detail key-value tables formatting on mobile */
            .card-body > table:not(.table),
            table.table-wrap {
                display: block;
                width: 100% !important;
                border: none;
            }
            .card-body > table:not(.table) tbody,
            .card-body > table:not(.table) tr,
            table.table-wrap tbody,
            table.table-wrap tr {
                display: flex;
                flex-direction: column;
                width: 100%;
                padding: 8px 0;
                border-bottom: 1px solid var(--border-color, #e5e7eb);
            }
            .card-body > table:not(.table) th,
            table.table-wrap th {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 0 4px 0 !important;
                font-size: 11.5px !important;
                text-transform: uppercase;
                letter-spacing: 0.03em;
                color: #64748b !important;
                text-align: left !important;
                font-weight: 600 !important;
            }
            .card-body > table:not(.table) td,
            table.table-wrap td {
                width: 100% !important;
                padding: 0 !important;
                font-size: 13.5px !important;
                color: var(--text-primary, #1e293b) !important;
                word-break: break-word;
            }
        }

        @media (max-width: 480px) {
            .page-content { padding: 12px; }
            .card-header { padding: 12px 14px; }
            .card-body { padding: 14px; }
            .card-footer { padding: 10px 14px; }
            .topbar { padding: 0 12px; }
            .topbar-title {
                font-size: 14px;
                max-width: 130px;
            }
            .stat-card {
                padding: 14px 16px;
                gap: 12px;
                border-left-width: 4px;
            }
            .stat-value {
                font-size: 20px;
            }
            .stat-icon {
                width: 40px;
                height: 40px;
            }
            .stat-icon svg {
                width: 20px;
                height: 20px;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

    
    <aside class="sidebar" id="sidebar">
        
        <div class="sidebar-brand">
            <div class="sidebar-brand-left">
                <div class="brand-tile">
                    <img src="<?php echo e(asset('images/logo-cos.png')); ?>" alt="Logo UKM-IT COS" onerror="this.onerror=null;this.src='<?php echo e(asset('logo-cos.png')); ?>';" />
                </div>
                <div class="brand-text-wrap">
                    <div class="brand-text-name" title="<?php echo e(\App\Models\Setting::get('org_name', 'UKM-IT Cyber Open Source')); ?>">UKM-IT COS</div>
                    <div class="brand-text-sub">Management system</div>
                </div>
            </div>
            <button class="mobile-close" id="mobile-close" aria-label="Tutup Menu">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-x'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
            </button>
        </div>

        <nav class="sidebar-nav">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-layout-dashboard'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Dashboard
            </a>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_members')): ?>
            <div class="nav-section-label">Organisasi</div>
            <a href="<?php echo e(route('admin.members.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.members.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-users'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Data Anggota
            </a>
            <a href="<?php echo e(route('admin.member-statuses.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.member-statuses.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Histori Status
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_periods')): ?>
            <div class="nav-section-label">Kepengurusan</div>
            <a href="<?php echo e(route('admin.periods.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.periods.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-calendar-days'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Periode
            </a>
            <a href="<?php echo e(route('admin.positions.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.positions.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="3"/><path d="M12 8v13M5 21h14"/><path d="M5 13h14"/></svg>
                Jabatan
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_management')): ?>
            <a href="<?php echo e(route('admin.managements.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.managements.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-users'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Struktur Pengurus
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_division')): ?>
            <div class="nav-section-label">Divisi</div>
            <a href="<?php echo e(route('admin.divisions.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.divisions.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-layout-dashboard'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Manajemen Divisi
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_division_members')): ?>
            <a href="<?php echo e(route('admin.kabid.members.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.kabid.members.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Anggota Bidang
            </a>
            <?php endif; ?>


            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_programs')): ?>
            <a href="<?php echo e(route('admin.programs.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.programs.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Program Kerja
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_activities')): ?>
            <a href="<?php echo e(route('admin.activities.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.activities.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Kegiatan
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_gallery')): ?>
            <a href="<?php echo e(route('admin.gallery.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.gallery.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-image'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Galeri Foto
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_incoming_letters', 'manage_outgoing_letters', 'manage_letter_templates'])): ?>
            <div class="nav-section-label">Administrasi</div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_incoming_letters')): ?>
            <a href="<?php echo e(route('admin.letters.incoming.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.letters.incoming.*') && !request()->routeIs('admin.letters.incoming.archive.index') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-mail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Surat Masuk
            </a>
            <a href="<?php echo e(route('admin.letters.incoming.archive.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.letters.incoming.archive.index') ? 'active' : ''); ?>" style="padding-left:36px; font-size:13px;">
                <svg viewBox="0 0 24 24" style="width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;"><path d="M21 8v13H3V8"/><path d="M1 3h22v5H1z"/><line x1="10" y1="12" x2="14" y2="12"/></svg>
                Arsip Surat Masuk
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_outgoing_letters')): ?>
            <a href="<?php echo e(route('admin.letters.outgoing.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.letters.outgoing.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-mail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Surat Keluar
            </a>
            <?php endif; ?>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_letter_templates')): ?>
            <a href="<?php echo e(route('admin.letter-templates.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.letter-templates.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Template Surat
            </a>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_agendas', 'manage_meetings', 'manage_minutes'])): ?>
            <div class="nav-section-label">Kegiatan & Rapat</div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_agendas')): ?>
            <a href="<?php echo e(route('admin.agendas.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.agendas.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-calendar-days'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Agenda Organisasi
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_meetings')): ?>
            <a href="<?php echo e(route('admin.meetings.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.meetings.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Rapat Organisasi
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_minutes')): ?>
            <a href="<?php echo e(route('admin.minutes.index') ?? '#'); ?>" class="nav-item <?php echo e(request()->routeIs('admin.minutes.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Notulen Rapat
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_news')): ?>
            <div class="nav-section-label">Publikasi</div>
            <a href="<?php echo e(route('admin.articles.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.articles.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Artikel / Berita
            </a>
            <a href="<?php echo e(route('admin.article-categories.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.article-categories.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                Kategori Artikel
            </a>
            <a href="<?php echo e(route('admin.proyek.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.proyek.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-folder-git-2'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Proyek Showcase
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_announcements')): ?>
            <a href="<?php echo e(route('admin.announcements.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.announcements.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                Pengumuman
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_registration')): ?>
            <div class="nav-section-label">Layanan Publik</div>
            <a href="<?php echo e(route('admin.registrations.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.registrations.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                Data Pendaftar
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['view_reports', 'manage_reports', 'review_reports', 'view_org_reports'])): ?>
            <div class="nav-section-label">Laporan</div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_reports')): ?>
            <a href="<?php echo e(route('admin.division-reports.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.division-reports.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Laporan Kegiatan Bidang
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('review_reports')): ?>
            <a href="<?php echo e(route('admin.report-reviews.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.report-reviews.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Review Laporan
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_org_reports')): ?>
            <a href="<?php echo e(route('admin.organization-reports.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.organization-reports.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Rekap Laporan
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_finance')): ?>
            <div class="nav-section-label">Keuangan</div>
            <a href="<?php echo e(route('admin.finances.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.finances.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-credit-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Transaksi Keuangan
            </a>
            <a href="<?php echo e(route('admin.finance-categories.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.finance-categories.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                Kategori Keuangan
            </a>
            <?php endif; ?>
            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_rab')): ?>
            <a href="<?php echo e(route('admin.rabs.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.rabs.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-file-text'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                RAB (Rencana Anggaran Biaya)
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['manage_users', 'manage_roles', 'manage_settings', 'view_activity_logs', 'manage_user_sessions'])): ?>
            <div class="nav-section-label">Sistem</div>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('view_activity_logs')): ?>
            <a href="<?php echo e(route('admin.activity-logs.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.activity-logs.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-shield-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Log Aktivitas Sistem
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_users')): ?>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                Akun Pengguna
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_roles')): ?>
            <a href="<?php echo e(route('admin.roles.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Role & Permission
            </a>
            <?php endif; ?>

            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage_settings')): ?>
            <a href="<?php echo e(route('admin.settings.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-settings'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Pengaturan
            </a>
            <?php endif; ?>

            <?php if(auth()->user()->can('manage_settings') || auth()->user()->hasRole('Humas')): ?>
            <a href="<?php echo e(route('admin.contacts.index')); ?>" class="nav-item <?php echo e(request()->routeIs('admin.contacts.*') ? 'active' : ''); ?>">
                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-mail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                Pesan Masuk
            </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-logout">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-log-out'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    
    <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true"></div>

    
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button class="mobile-toggle" id="mobile-toggle" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="sidebar">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                </button>
                <span class="topbar-title"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></span>
                <?php if (! empty(trim($__env->yieldContent('breadcrumb')))): ?>
                    <span class="topbar-breadcrumb"><?php echo $__env->yieldContent('breadcrumb'); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="topbar-right">
                <!-- NOTIFICATION BELL -->
                <div class="notification-dropdown relative" id="notification-container" style="position: relative;">
                    <button type="button" class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-slate-300/50 transition-colors relative" id="notification-toggle" style="background: none; border: none; cursor: pointer;">
                        <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-bell'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5 text-slate-600','style' => 'width: 20px; height: 20px; color: #475569;']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                        <span id="unread-badge" class="absolute flex items-center justify-center min-w-[16px] h-4 px-1 font-bold text-white bg-red-500 rounded-full hidden" style="position: absolute; top: 0px; right: 0px; font-size: 10px; background: #EF4444; color: white; border-radius: 9999px; min-width: 16px; height: 16px; display: none; align-items: center; justify-content: center;">
                            0
                        </span>
                    </button>
                    
                    <!-- Dropdown Content -->
                    <div id="notification-menu" class="absolute right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-lg hidden flex-col z-50 overflow-hidden" style="position: absolute; right: 0; top: 40px; width: 320px; background: white; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); max-height: 400px; display: none; flex-direction: column; z-index: 50;">
                        <div class="p-3 border-b border-gray-100 flex items-center justify-between bg-gray-50/50" style="padding: 12px; border-bottom: 1px solid #F1F5F9; background: #F8FAFC; display: flex; justify-content: space-between; align-items: center;">
                            <span class="font-semibold text-gray-900 text-sm" style="font-weight: 600; font-size: 14px; color: #111827;">Notifikasi</span>
                            <form action="<?php echo e(route('admin.notifications.mark-all-read')); ?>" method="POST" style="margin:0;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="text-xs font-medium text-blue-600 hover:text-blue-700" style="background: none; border: none; cursor: pointer; font-size: 12px; font-weight: 500; color: #2563EB;">Tandai ✓</button>
                            </form>
                        </div>
                        <div id="notification-list" class="flex-1 overflow-y-auto overflow-x-hidden" style="flex: 1; overflow-y: auto; overflow-x: hidden;">
                            <!-- Items inserted by JS -->
                        </div>
                        <div class="p-2 border-t border-gray-100 bg-gray-50 text-center" style="padding: 8px; border-top: 1px solid #F1F5F9; background: #F8FAFC; text-align: center;">
                            <a href="<?php echo e(route('admin.notifications.index')); ?>" class="text-xs font-medium text-blue-600 hover:text-blue-700 block w-full py-1" style="font-size: 12px; font-weight: 500; color: #2563EB; text-decoration: none; display: block;">Lihat Semua →</a>
                        </div>
                    </div>
                </div>

                <div class="user-dropdown-toggle" id="user-dropdown-toggle" style="position: relative;">
                    <div class="flex-col" style="text-align: right;">
                        <div class="user-name-sm"><?php echo e(auth()->user()->name); ?></div>
                        <div class="user-role-sm"><?php echo e(auth()->user()->getRoleNames()->first() ?? 'User'); ?></div>
                    </div>
                    <div class="user-avatar-sm"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div>
                    
                    <!-- User Dropdown Menu -->
                    <div id="user-dropdown-menu" class="absolute right-0 mt-2 bg-white border border-gray-200 rounded-xl shadow-lg hidden flex-col z-50 overflow-hidden" style="position: absolute; right: 0; top: 100%; width: 200px; background: white; border: 1px solid #E2E8F0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); display: none; flex-direction: column; z-index: 50;">
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="margin: 0;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" style="width: 100%; padding: 12px 16px; text-align: left; background: none; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 13px; color: #DC2626;">
                                <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-log-out'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                                Keluar Sistem
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="page-content relative overflow-hidden">
            <?php if (isset($component)) { $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cos-shapes','data' => ['variant' => 'minimal']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cos-shapes'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'minimal']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $attributes = $__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__attributesOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70)): ?>
<?php $component = $__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70; ?>
<?php unset($__componentOriginal1349dc3aaec4dda3ad92968bcc0b1d70); ?>
<?php endif; ?>
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            
            <?php if(session('error')): ?>
                <div class="alert alert-error">
                    <?php if (isset($component)) { $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c = $attributes; } ?>
<?php $component = BladeUI\Icons\Components\Svg::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('lucide-circle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\BladeUI\Icons\Components\Svg::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $attributes = $__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__attributesOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c)): ?>
<?php $component = $__componentOriginal643fe1b47aec0b76658e1a0200b34b2c; ?>
<?php unset($__componentOriginal643fe1b47aec0b76658e1a0200b34b2c); ?>
<?php endif; ?>
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <script>
        // ── Mobile Drawer Open / Close / Overlay Logic ──
        (function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggleBtn = document.getElementById('mobile-toggle');
            const closeBtn = document.getElementById('mobile-close');

            function openSidebar() {
                if (!sidebar) return;
                sidebar.classList.add('open');
                if (overlay) overlay.classList.add('active');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                if (!sidebar) return;
                sidebar.classList.remove('open');
                if (overlay) overlay.classList.remove('active');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (sidebar && sidebar.classList.contains('open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    closeSidebar();
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Close on Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar && sidebar.classList.contains('open')) {
                    closeSidebar();
                }
            });

            // Close drawer when window is resized to desktop (> 768px)
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768 && sidebar && sidebar.classList.contains('open')) {
                    closeSidebar();
                }
            });
        })();

        // User Dropdown Logic
        const userToggle = document.getElementById('user-dropdown-toggle');
        const userMenu = document.getElementById('user-dropdown-menu');
        
        if (userToggle && userMenu) {
            userToggle.addEventListener('click', function(e) {
                if (userMenu.style.display === 'none') {
                    userMenu.style.display = 'flex';
                } else {
                    userMenu.style.display = 'none';
                }
                e.stopPropagation();
            });
            
            document.addEventListener('click', function(e) {
                if (!userMenu.contains(e.target) && !userToggle.contains(e.target)) {
                    userMenu.style.display = 'none';
                }
            });
        }

        // Notification Logic
        document.addEventListener('DOMContentLoaded', function() {
            const notifToggle = document.getElementById('notification-toggle');
            const notifMenu = document.getElementById('notification-menu');
            const notifList = document.getElementById('notification-list');
            const unreadBadge = document.getElementById('unread-badge');
            
            function toggleMenu(e) {
                if (notifMenu.style.display === 'none') {
                    notifMenu.style.display = 'flex';
                    fetchNotifications();
                } else {
                    notifMenu.style.display = 'none';
                }
                e.stopPropagation();
            }

            notifToggle.addEventListener('click', toggleMenu);

            document.addEventListener('click', function(e) {
                if (!notifMenu.contains(e.target) && !notifToggle.contains(e.target)) {
                    notifMenu.style.display = 'none';
                }
            });

            function fetchNotifications() {
                fetch('<?php echo e(route("admin.notifications.fetch")); ?>')
                    .then(res => res.json())
                    .then(data => {
                        updateBadge(data.unreadCount);
                        renderList(data.notifications);
                    });
            }

            function updateBadge(count) {
                if (count > 0) {
                    unreadBadge.textContent = count;
                    unreadBadge.style.display = 'flex';
                } else {
                    unreadBadge.style.display = 'none';
                }
            }

            function renderList(notifications) {
                if (notifications.length === 0) {
                    notifList.innerHTML = '<div style="padding: 16px; text-align: center; font-size: 12px; color: #64748B;">Belum ada notifikasi.</div>';
                    return;
                }

                notifList.innerHTML = notifications.map(n => `
                    <div style="padding: 12px; border-bottom: 1px solid #F8FAFC; transition: background 0.2s; background: ${!n.read_at ? '#EFF6FF' : 'transparent'};">
                        <div style="display: flex; gap: 12px; align-items: flex-start;">
                            <div style="flex: 1; min-width: 0;">
                                <p style="font-size: 13px; font-weight: 500; color: #111827; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${n.title}</p>
                                <p style="font-size: 12px; color: #64748B; margin-bottom: 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">${n.message}</p>
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 4px;">
                                    <span style="font-size: 10px; color: #94A3B8;">${n.created_at_diff}</span>
                                    <a href="/admin/notifications/${n.id}/read" style="font-size: 11px; font-weight: 500; color: #2563EB; text-decoration: none;">
                                        ${n.action_url ? 'Lihat Detail' : (!n.read_at ? 'Tandai Dibaca' : '')}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            }

            // Initial fetch to show badge
            fetchNotifications();
            // Refresh every 60 seconds
            setInterval(fetchNotifications, 60000);

            // Session Heartbeat (every 120 seconds) for accurate online & session termination detection
            setInterval(function() {
                fetch('<?php echo e(route("admin.session.heartbeat")); ?>', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                        'Accept': 'application/json'
                    }
                }).then(function(res) {
                    if (res.status === 401) {
                        window.location.href = '<?php echo e(route("login")); ?>';
                    }
                }).catch(function() {});
            }, 120000);
        });

        // ── SIDEBAR SCROLL POSITION & ACTIVE STATE ──────────────────────
        (function() {
            const sidebarNav = document.querySelector('.sidebar-nav');
            const currentPath = window.location.pathname;

            // 1. Fallback untuk active class jika belum terpasang dari server Blade
            let activeItem = document.querySelector('.sidebar-nav .nav-item.active');

            if (!activeItem) {
                document.querySelectorAll('.sidebar-nav .nav-item').forEach(function(link) {
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;

                    try {
                        const linkPath = new URL(href, window.location.origin).pathname;
                        const isDashboard = linkPath === '/admin/dashboard' || linkPath.endsWith('/dashboard');
                        const isMatch = isDashboard
                            ? currentPath === linkPath
                            : currentPath === linkPath || currentPath.startsWith(linkPath + '/') || currentPath.startsWith(linkPath.replace(/\/$/, '') + '/');

                        if (isMatch) {
                            link.classList.add('active');
                            activeItem = link;
                        }
                    } catch (e) {}
                });
            }

            // 2. Simpan posisi scroll sidebar setiap kali user scroll sidebar
            if (sidebarNav) {
                const SCROLL_KEY = 'admin_sidebar_scroll_top';
                
                sidebarNav.addEventListener('scroll', function() {
                    sessionStorage.setItem(SCROLL_KEY, sidebarNav.scrollTop);
                }, { passive: true });

                // 3. Kembalikan posisi scroll setelah halaman selesai dimuat
                const savedScroll = sessionStorage.getItem(SCROLL_KEY);
                if (savedScroll !== null) {
                    sidebarNav.scrollTop = parseInt(savedScroll, 10);
                } else if (activeItem) {
                    // Jika belum ada posisi tersimpan, scroll langsung ke menu aktif
                    activeItem.scrollIntoView({ block: 'center', inline: 'nearest' });
                }

                // 4. Pastikan menu aktif terlihat (jika berada di luar viewport sidebar)
                if (activeItem) {
                    const navRect = sidebarNav.getBoundingClientRect();
                    const itemRect = activeItem.getBoundingClientRect();
                    
                    const isOutOfView = itemRect.top < navRect.top || itemRect.bottom > navRect.bottom;
                    if (isOutOfView) {
                        activeItem.scrollIntoView({ block: 'center', inline: 'nearest' });
                        sessionStorage.setItem(SCROLL_KEY, sidebarNav.scrollTop);
                    }
                }
            }
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\SEMESTER 4\PEMROGRAMAN WEB 2\LARAVELL\website-cos\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
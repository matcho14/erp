<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') | {{ config('app.name') }}</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --bg-primary:    #0f1117;
            --bg-secondary:  #161b22;
            --bg-card:       #1c2333;
            --bg-hover:      #21283a;
            --border-color:  #30363d;
            --accent:        #4f8ef7;
            --accent-hover:  #3d7ef5;
            --accent-light:  rgba(79,142,247,0.12);
            --success:       #3fb950;
            --success-light: rgba(63,185,80,0.12);
            --warning:       #d29922;
            --warning-light: rgba(210,153,34,0.12);
            --danger:        #f85149;
            --danger-light:  rgba(248,81,73,0.12);
            --purple:        #8b5cf6;
            --purple-light:  rgba(139,92,246,0.12);
            --text-primary:  #e6edf3;
            --text-secondary:#8b949e;
            --text-muted:    #6e7681;
            --sidebar-width: 260px;
            --header-height: 60px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Cairo', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            right: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-secondary);
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: transform 0.3s ease;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--border-color) transparent;
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-logo .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--accent), var(--purple));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .sidebar-logo .logo-text {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .sidebar-logo .logo-sub {
            font-size: 11px;
            color: var(--text-secondary);
            font-weight: 400;
        }

        .sidebar-nav {
            flex: 1;
            padding: 12px 10px;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 12px 10px 6px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
            position: relative;
        }

        .nav-item:hover {
            background: var(--bg-hover);
            color: var(--text-primary);
        }

        .nav-item.active {
            background: var(--accent-light);
            color: var(--accent);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: var(--accent);
            border-radius: 0 3px 3px 0;
        }

        .nav-item i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-badge {
            margin-right: auto;
            background: var(--danger);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 10px;
        }

        /* Expandable nav group */
        .nav-group-toggle {
            cursor: pointer;
            user-select: none;
        }

        .nav-group-toggle .arrow {
            margin-right: auto;
            font-size: 12px;
            transition: transform 0.2s;
        }

        .nav-group-toggle.open .arrow {
            transform: rotate(90deg);
        }

        .nav-sub {
            display: none;
            padding-right: 28px;
        }

        .nav-sub.open { display: block; }

        .nav-sub .nav-item {
            font-size: 12.5px;
            padding: 7px 12px;
            color: var(--text-muted);
        }

        .sidebar-footer {
            padding: 14px;
            border-top: 1px solid var(--border-color);
        }

        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 8px;
            background: var(--bg-hover);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--purple));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .user-info .user-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-info .user-role {
            font-size: 11px;
            color: var(--text-secondary);
        }

        .logout-btn {
            margin-right: auto;
            color: var(--text-muted);
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: color 0.2s;
        }

        .logout-btn:hover { color: var(--danger); }

        /* ========== MAIN CONTENT ========== */
        .main-wrapper {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ========== HEADER ========== */
        .top-header {
            position: sticky;
            top: 0;
            z-index: 900;
            height: var(--header-height);
            background: rgba(22,27,34,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            padding: 0 24px;
            gap: 16px;
        }

        .header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
        }

        .header-breadcrumb {
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .header-actions {
            margin-right: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-hover);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.2s;
            text-decoration: none;
            position: relative;
        }

        .header-btn:hover {
            background: var(--bg-card);
            color: var(--text-primary);
            border-color: var(--accent);
        }

        .header-btn .badge {
            position: absolute;
            top: -4px;
            left: -4px;
            width: 16px;
            height: 16px;
            background: var(--danger);
            border-radius: 50%;
            font-size: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        /* ========== PAGE CONTENT ========== */
        .page-content {
            flex: 1;
            padding: 24px;
        }

        /* ========== ALERTS ========== */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid;
        }

        .alert-success { background: var(--success-light); border-color: var(--success); color: var(--success); }
        .alert-danger  { background: var(--danger-light);  border-color: var(--danger);  color: var(--danger); }
        .alert-warning { background: var(--warning-light); border-color: var(--warning); color: var(--warning); }

        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-muted); }

        /* ========== MOBILE ========== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            z-index: 999;
        }

        .mobile-menu-btn {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-hover);
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 18px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .sidebar-overlay.open {
                display: block;
            }
            .main-wrapper {
                margin-right: 0;
            }
            .mobile-menu-btn {
                display: flex;
            }
            .page-content {
                padding: 16px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Mobile Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

{{-- ===== SIDEBAR ===== --}}
<aside class="sidebar" id="sidebar">
    {{-- Logo --}}
    <div class="sidebar-logo">
        <div class="logo-icon">💼</div>
        <div>
            <div class="logo-text">نظام الإدارة</div>
            <div class="logo-sub">المالية والمحاسبية</div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- الرئيسية --}}
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            لوحة التحكم
        </a>

        {{-- المحاسبة --}}
        <div class="nav-section-label">المحاسبة</div>

        <a href="{{ route('accounts.index') }}" class="nav-item {{ request()->routeIs('accounts.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3-fill"></i>
            شجرة الحسابات
        </a>

        <a href="{{ route('journal-entries.index') }}" class="nav-item {{ request()->routeIs('journal-entries.*') ? 'active' : '' }}">
            <i class="bi bi-journal-text"></i>
            القيود اليومية
        </a>

        <a href="{{ route('payment-vouchers.index') }}" class="nav-item {{ request()->routeIs('payment-vouchers.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            سندات القبض والصرف
        </a>

        {{-- المبيعات --}}
        <div class="nav-section-label">المبيعات</div>

        <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            العملاء
        </a>

        <a href="{{ route('sales-invoices.index') }}" class="nav-item {{ request()->routeIs('sales-invoices.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text-fill"></i>
            فواتير المبيعات
        </a>

        {{-- المشتريات --}}
        <div class="nav-section-label">المشتريات</div>

        <a href="{{ route('suppliers.index') }}" class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i>
            الموردون
        </a>

        <a href="{{ route('purchase-invoices.index') }}" class="nav-item {{ request()->routeIs('purchase-invoices.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-arrow-down-fill"></i>
            فواتير المشتريات
        </a>

        {{-- المخازن --}}
        <div class="nav-section-label">المخازن</div>

        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i>
            المنتجات والأصناف
        </a>

        <a href="{{ route('warehouses.index') }}" class="nav-item {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i>
            المستودعات
        </a>

        {{-- الأصول --}}
        <div class="nav-section-label">الأصول والمصروفات</div>

        <a href="{{ route('fixed-assets.index') }}" class="nav-item {{ request()->routeIs('fixed-assets.*') ? 'active' : '' }}">
            <i class="bi bi-buildings-fill"></i>
            الأصول الثابتة
        </a>

        <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            المصروفات
        </a>

        {{-- التقارير --}}
        <div class="nav-section-label">التقارير المالية</div>

        <a href="{{ route('reports.trial-balance') }}" class="nav-item {{ request()->routeIs('reports.trial-balance') ? 'active' : '' }}">
            <i class="bi bi-balance-scale"></i>
            ميزان المراجعة
        </a>

        <a href="{{ route('reports.income-statement') }}" class="nav-item {{ request()->routeIs('reports.income-statement') ? 'active' : '' }}">
            <i class="bi bi-graph-up-arrow"></i>
            قائمة الدخل
        </a>

        <a href="{{ route('reports.balance-sheet') }}" class="nav-item {{ request()->routeIs('reports.balance-sheet') ? 'active' : '' }}">
            <i class="bi bi-pie-chart-fill"></i>
            الميزانية العمومية
        </a>

        <a href="{{ route('reports.general-ledger') }}" class="nav-item {{ request()->routeIs('reports.general-ledger') ? 'active' : '' }}">
            <i class="bi bi-book-fill"></i>
            دفتر الأستاذ العام
        </a>

        <a href="{{ route('reports.aging-report') }}" class="nav-item {{ request()->routeIs('reports.aging-report') ? 'active' : '' }}">
            <i class="bi bi-hourglass-split"></i>
            تقرير أعمار الديون
        </a>

    </nav>

    {{-- User Footer --}}
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">{{ mb_substr(auth()->user()->name ?? 'م', 0, 1) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name ?? 'مستخدم' }}</div>
                <div class="user-role">{{ auth()->user()->job_title ?? 'مدير النظام' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn" title="تسجيل الخروج">
                    <i class="bi bi-box-arrow-left"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ===== MAIN WRAPPER ===== --}}
<div class="main-wrapper">
    {{-- Header --}}
    <header class="top-header">
        <button class="mobile-menu-btn" onclick="openSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <div class="header-title">@yield('header', 'لوحة التحكم')</div>
            <div class="header-breadcrumb">
                <span>الرئيسية</span>
                @hasSection('breadcrumb')
                    <i class="bi bi-chevron-left" style="font-size:10px"></i>
                    @yield('breadcrumb')
                @endif
            </div>
        </div>
        <div class="header-actions">
            <a href="{{ route('reports.index') }}" class="header-btn" title="التقارير">
                <i class="bi bi-bar-chart-line"></i>
            </a>
            <a href="{{ route('journal-entries.create') }}" class="header-btn" title="قيد جديد">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
    </header>

    {{-- Page Content --}}
    <main class="page-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebarOverlay').classList.add('open');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebarOverlay').classList.remove('open');
    }

    // Nav group toggles
    document.querySelectorAll('.nav-group-toggle').forEach(el => {
        el.addEventListener('click', () => {
            el.classList.toggle('open');
            const sub = el.nextElementSibling;
            if(sub) sub.classList.toggle('open');
        });
    });
</script>

@stack('scripts')
</body>
</html>

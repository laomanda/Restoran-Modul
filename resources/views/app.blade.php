<!DOCTYPE html>
<html lang="id">

<head>
    @yield('head')
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #333;
        }

        .dashboard {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: #f4f4f4;
            border-right: 1px solid #ddd;
            padding: 1rem;
            display: flex;
            flex-direction: column;
        }

        .sidebar a {
            padding: .75rem 1rem;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: .5rem;
            transition: background-color .2s ease;
        }

        .sidebar a:hover {
            background: #ddd;
        }

        .sidebar .sidebar-item.active {
            background: #ddd;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .header {
            height: 50px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
            background: #fff;
            font-weight: bold;
            user-select: none;
        }

        .header .title {
            font-size: 1.2rem;
        }

        .header .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: .9rem;
        }

        .header button {
            padding: .3rem .7rem;
            border: 1px solid #888;
            background: #fff;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color .2s ease;
        }

        .header button:hover {
            background: #eee;
        }

        .content {
            padding: 1rem;
            overflow-y: auto;
            flex: 1;
            background: #fafafa;
        }

        /* ====== THEME TIPIS ====== */
        :root {
            --brand: #2563eb;
            /* biru tipis */
            --brand-2: #111827;
            --muted: #6b7280;
            --bg: #fafafa;
            --card: #ffffff;
            --border: #e5e7eb;
            --ok: #16a34a;
            --warn: #f59e0b;
            --danger: #dc2626;
        }

        /* ====== CARD ====== */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 16px rgb(0 0 0 / 3%);
            margin-bottom: 1rem;
        }

        .card h1,
        .card h2,
        .card h3 {
            margin-bottom: .75rem;
        }

        /* ====== GRID ====== */
        .row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .col {
            flex: 1 1 240px;
        }

        /* ====== TABLE ====== */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
        }

        .table th,
        .table td {
            padding: .75rem .9rem;
            border-bottom: 1px solid var(--border);
            font-size: .95rem;
        }

        .table thead th {
            background: #f8fafc;
            color: #111827;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        /* ====== BUTTON ====== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .5rem .8rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            color: #111827;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: transform .05s ease, background-color .2s ease, border-color .2s ease;
        }

        .btn:hover {
            background: #f3f4f6;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
            border-color: var(--brand);
        }

        .btn-primary:hover {
            filter: brightness(.96);
        }

        .btn-danger {
            border-color: var(--danger);
            color: #fff;
            background: var(--danger);
        }

        .btn-ghost {
            background: transparent;
        }

        .btn-sm {
            padding: .35rem .6rem;
            font-weight: 600;
        }

        /* ====== BADGE ====== */
        .badge {
            display: inline-block;
            padding: .2rem .5rem;
            border-radius: 999px;
            font-size: .8rem;
            border: 1px solid var(--border);
            background: #fff;
        }

        .badge-ok {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .badge-warn {
            background: #fffbeb;
            color: #92400e;
            border-color: #fde68a;
        }

        /* ====== FORM ====== */
        .form {
            display: grid;
            gap: .9rem;
            max-width: 720px;
        }

        .form .field {
            display: grid;
            gap: .35rem;
        }

        .form label {
            font-size: .9rem;
            color: var(--brand-2);
            font-weight: 600;
        }

        .form input[type="text"],
        .form input[type="number"],
        .form input[type="date"],
        .form select,
        .form textarea {
            padding: .6rem .7rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            outline: none;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .form textarea {
            min-height: 110px;
            resize: vertical;
        }

        .form :is(input, select, textarea):focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgb(37 99 235 / 15%);
        }

        /* ====== ALERT ====== */
        .alert {
            padding: .7rem .9rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #fff;
            margin-bottom: .8rem;
        }

        .alert-success {
            border-color: #bbf7d0;
            background: #ecfdf5;
            color: #166534;
        }

        .alert-error {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        /* ====== SPACING UTIL ====== */
        .mb-1 {
            margin-bottom: .25rem;
        }

        .mb-2 {
            margin-bottom: .5rem;
        }

        .mb-3 {
            margin-bottom: .75rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mt-2 {
            margin-top: .5rem;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        /* ====== HEADER subtle stick ====== */
        .header {
            position: sticky;
            top: 0;
            backdrop-filter: saturate(180%) blur(2px);
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 980px) {
            .sidebar {
                width: 200px;
            }
        }

        @media (max-width: 720px) {
            .dashboard {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                flex-direction: row;
                overflow: auto;
                gap: .5rem;
            }

            .sidebar a {
                white-space: nowrap;
                margin-bottom: 0;
            }
        }

        @media print {

            .sidebar,
            .header {
                display: none !important;
            }

            .main-content,
            .content {
                margin: 0 !important;
                padding: 0 !important;
            }

            .content>.card {
                border: none !important;
                box-shadow: none !important;
            }

            .btn,
            .alert,
            form {
                display: none !important;
            }

            /* sembunyikan kontrol */
            body {
                background: #fff !important;
            }
        }
    </style>
</head>

<body>
    @php
        $role = Auth::user()->role ?? 'guest';

        // menu per role (sesuai modul)
        $menusByRole = [
            'admin' => [
                ['label' => 'Meja', 'route' => 'feature.meja'],
                ['label' => 'Hidangan', 'route' => 'feature.hidangan'],
                ['label' => 'Laporan', 'route' => 'feature.laporan'],
            ],
            'waiter' => [
                ['label' => 'Hidangan', 'route' => 'feature.hidangan'],
                ['label' => 'Pelanggan', 'route' => 'feature.pelanggan'],
                ['label' => 'Pesanan', 'route' => 'feature.pesanan'],
                ['label' => 'Laporan', 'route' => 'feature.laporan'],
            ],
            'kasir' => [
                ['label' => 'Transaksi', 'route' => 'feature.transaksi'],
            ],
            'owner' => [
                ['label' => 'Laporan', 'route' => 'feature.laporan'],
            ],
        ];

        $menus = $menusByRole[$role] ?? [];
    @endphp



    <div class="dashboard">
        <nav class="sidebar">
            <a class="sidebar-item {{ request()->is('dashboard') ? 'active' : '' }}"
                href="{{ url('dashboard') }}">Dashboard</a>

            @foreach ($menus as $m)
                @php $isActive = request()->routeIs($m['route'].'*'); @endphp
                <a class="sidebar-item {{ $isActive ? 'active' : '' }}" href="{{ route($m['route']) }}">
                    {{ $m['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="main-content">
            <header class="header">
                <div class="title">Dashboard {{ ucfirst($role) }}</div>
                <div class="user-section">
                    <div class="username">{{ Auth::user()->name }}</div>
                    <form action="{{ route('logout') }}" method="GET">
                        <button id="logoutBtn">Logout</button>
                    </form>
                </div>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.querySelectorAll('.sidebar-item').forEach(item => {
            if (!item.id) item.id = 'sidebar-' + item.textContent.trim().toLowerCase().replace(/\s+/g, '-');
        });
    </script>
    @yield('script')
</body>

</html>

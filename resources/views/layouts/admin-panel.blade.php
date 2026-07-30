<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/chils-logo.svg" type="image/svg+xml">
    <title>@yield('title', 'CHILS Admin Panel')</title>
    <style>
        :root {
            --rose-50: #fff2f5;
            --rose-100: #f8dfe5;
            --rose-200: #efc3cb;
            --rose-300: #dfa1ad;
            --rose-400: #cb8292;
            --rose-500: #ad6575;
            --ink: #181113;
            --muted: #746169;
            --card: rgba(255, 255, 255, .88);
            --line: rgba(190, 119, 134, .22);
            --shadow: 0 12px 28px rgba(161, 78, 96, .18);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 95% 92%, rgba(238, 153, 174, .42) 0 9%, transparent 10%),
                radial-gradient(circle at 85% 5%, rgba(245, 201, 211, .52) 0 14%, transparent 15%),
                linear-gradient(120deg, #e9b1b8 0%, #fff9fb 44%, #ffdce6 100%);
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                radial-gradient(#e1a0ad 1.5px, transparent 1.5px),
                linear-gradient(35deg, transparent 48%, rgba(198, 111, 130, .2) 49%, transparent 51%);
            background-position: right 60px top 96px, right 180px top -80px;
            background-size: 17px 17px, 260px 260px;
            opacity: .55;
        }
        .shell {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 214px minmax(0, 1fr);
            min-height: 100vh;
        }
        .sidebar {
            min-height: 100vh;
            padding: 20px 12px;
            background: linear-gradient(180deg, rgba(216, 154, 160, .86), rgba(229, 180, 185, .82));
            box-shadow: 8px 0 26px rgba(141, 73, 87, .13);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 26px;
            padding: 0 4px;
            font-size: 13px;
            font-weight: 900;
            white-space: nowrap;
        }
        .brand-logo {
            width: 74px;
            height: auto;
            display: block;
            flex: 0 0 auto;
        }
        .brand-text {
            display: grid;
            gap: 1px;
            line-height: 1.05;
        }
        .brand-text strong {
            color: #8e4c61;
            font-size: 13px;
            letter-spacing: .3px;
        }
        .brand-text span {
            color: #3d2a31;
            font-size: 10px;
            font-weight: 900;
        }
        .nav-icon, .top-icon, .avatar, .stat-icon, .mini-img {
            display: inline-grid;
            place-items: center;
        }
        .nav {
            display: grid;
            gap: 8px;
        }
        .nav a, .logout-link {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 36px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #211a1d;
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            padding: 0 10px;
            text-align: left;
            text-decoration: none;
        }
        .nav a.active {
            background: rgba(255, 245, 248, .72);
            color: #8e4c61;
            box-shadow: var(--shadow);
        }
        .nav-icon {
            width: 18px;
            height: 18px;
            border: 1.8px solid currentColor;
            border-radius: 5px;
            font-size: 10px;
            line-height: 1;
        }
        .logout-link {
            margin-top: 210px;
            width: 100%;
        }
        .content {
            min-width: 0;
            padding: 10px 12px 20px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 46px;
            border: 1px solid rgba(255, 255, 255, .7);
            border-radius: 4px;
            background: rgba(255, 255, 255, .86);
            padding: 0 14px;
            box-shadow: var(--shadow);
        }
        .project {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 900;
        }
        .lamp {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff4bd;
            color: #9a6b2c;
            font-size: 11px;
        }
        .top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
            color: #af6678;
        }
        .top-icon {
            width: 19px;
            height: 19px;
            border: 2px solid currentColor;
            border-radius: 50% 50% 45% 45%;
        }
        .avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(180deg, #ffd2df, #f7aac0);
            color: #bf657b;
            font-size: 14px;
            font-weight: 900;
        }
        h1 {
            margin: 18px 0 14px;
            font-size: 24px;
            line-height: 1.1;
        }
        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 18px 0 12px;
        }
        .page-head h1 { margin: 0; }
        .btn {
            border: 0;
            border-radius: 7px;
            background: linear-gradient(180deg, #c98290, #a96070);
            color: #fff;
            cursor: pointer;
            font-weight: 900;
            padding: 10px 14px;
            box-shadow: 0 8px 18px rgba(161, 78, 96, .24);
        }
        .btn.light {
            background: #f7d7dd;
            color: #773f4c;
            box-shadow: none;
        }
        .card {
            border-radius: 10px;
            background: var(--card);
            box-shadow: var(--shadow);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 18px;
        }
        .stat {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 74px;
            padding: 14px;
        }
        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f6cdd4, #ce7f8e);
            color: #fff;
            font-weight: 900;
        }
        .label {
            margin: 0 0 3px;
            font-size: 12px;
            text-transform: uppercase;
        }
        .value {
            margin: 0;
            font-size: 24px;
            font-weight: 950;
            line-height: 1.05;
        }
        .value.small { font-size: 15px; }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .panel {
            min-height: 205px;
            padding: 16px;
        }
        .panel h2 {
            margin: 0 0 14px;
            font-size: 16px;
            text-transform: uppercase;
        }
        .line-chart {
            height: 142px;
            padding: 8px 12px 0;
            background:
                linear-gradient(#0000 32%, rgba(169, 84, 104, .14) 33%, #0000 34%),
                linear-gradient(#0000 64%, rgba(169, 84, 104, .14) 65%, #0000 66%);
        }
        .line-chart svg {
            width: 100%;
            height: 104px;
            overflow: visible;
        }
        .months {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            font-size: 13px;
        }
        .months span:nth-child(2) { text-align: center; }
        .months span:nth-child(3) { text-align: right; }
        .bars {
            height: 142px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 14px;
            padding: 0 8px;
        }
        .bar {
            width: 34px;
            border-radius: 5px;
            background: linear-gradient(180deg, #e6a4ae, #f3d2d6);
        }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .search {
            width: min(330px, 100%);
            border: 1px solid var(--line);
            border-radius: 7px;
            background: rgba(255,255,255,.84);
            padding: 10px 12px;
            outline: 0;
        }
        .select {
            border: 1px solid var(--line);
            border-radius: 7px;
            background: rgba(255,255,255,.84);
            padding: 10px 12px;
            font-weight: 800;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }
        .product-card {
            border-radius: 10px;
            background: rgba(255,255,255,.86);
            box-shadow: var(--shadow);
            padding: 10px;
            cursor: pointer;
        }
        .product-img, .detail-img {
            min-height: 112px;
            border-radius: 8px;
            background:
                radial-gradient(circle at 55% 26%, rgba(255,255,255,.8) 0 5%, transparent 6%),
                linear-gradient(180deg, #f2bcc5, #f8e2e6);
            display: grid;
            place-items: center;
            color: #ad6575;
            font-weight: 950;
            font-size: 34px;
        }
        .product-card h3 {
            margin: 9px 0 2px;
            font-size: 13px;
        }
        .product-card p {
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            font-weight: 800;
        }
        .product-card strong {
            display: block;
            margin-top: 3px;
            font-size: 12px;
        }
        .rec-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .rec-main { grid-column: 1 / -1; }
        .rec-row {
            display: grid;
            grid-template-columns: 1fr 70px 70px;
            gap: 10px;
            align-items: center;
            min-height: 34px;
            border-bottom: 1px solid rgba(190, 119, 134, .14);
            font-size: 13px;
            font-weight: 800;
        }
        .rank {
            display: inline-grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            margin-right: 8px;
            background: #e9a0ad;
            color: #fff;
        }
        .progress {
            height: 7px;
            border-radius: 999px;
            background: #f5dce1;
            overflow: hidden;
        }
        .progress span {
            display: block;
            height: 100%;
            background: #d48696;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
            background: rgba(255,255,255,.82);
            box-shadow: var(--shadow);
        }
        th, td {
            border-bottom: 1px solid rgba(190, 119, 134, .16);
            padding: 11px 12px;
            text-align: left;
            font-size: 13px;
        }
        th { background: #f7d7dd; }
        .pill {
            display: inline-flex;
            border-radius: 999px;
            background: #dff0d7;
            color: #447a3f;
            padding: 4px 9px;
            font-weight: 900;
        }
        .pill.admin { background: #f4d7d9; color: #884755; }
        .action-btn {
            border: 0;
            border-radius: 6px;
            background: #f2cbd2;
            color: #944d5d;
            padding: 7px 9px;
            font-weight: 900;
        }
        .form-grid {
            display: grid;
            gap: 12px;
            text-align: left;
        }
        .field label {
            display: block;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
        }
        .field input, .field select {
            width: 100%;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: rgba(255,255,255,.88);
            color: var(--ink);
            font: inherit;
            padding: 10px 12px;
            outline: 0;
        }
        .field input:focus, .field select:focus {
            border-color: #c98290;
            box-shadow: 0 0 0 3px rgba(201, 130, 144, .18);
        }
        .form-message {
            display: none;
            margin: 0;
            border-radius: 7px;
            padding: 9px 11px;
            font-size: 13px;
            font-weight: 800;
        }
        .form-message.show { display: block; }
        .form-message.error {
            background: rgba(229, 92, 92, .12);
            color: #8a3030;
        }
        .form-message.success {
            background: rgba(94, 158, 86, .13);
            color: #3f7339;
        }
        .report-grid {
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            gap: 14px;
        }
        .report-small {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
            margin-top: 14px;
        }
        .activity {
            display: grid;
            gap: 9px;
            margin-top: 8px;
        }
        .activity span {
            display: block;
            height: 10px;
            border-radius: 999px;
            background: linear-gradient(90deg, #d48696 var(--w), #f6dfe4 var(--w));
        }
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            place-items: center;
            background: rgba(68, 39, 48, .42);
            backdrop-filter: blur(2px);
            padding: 18px;
        }
        .modal-backdrop.show { display: grid; }
        .modal {
            width: min(390px, 100%);
            border-radius: 10px;
            background: rgba(255,255,255,.94);
            box-shadow: 0 24px 70px rgba(92, 45, 58, .34);
            padding: 24px;
            text-align: center;
        }
        .modal h2 {
            margin: 0 0 10px;
            font-size: 22px;
        }
        .modal p {
            margin: 0 0 18px;
            color: var(--muted);
        }
        .modal-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .detail-modal {
            width: min(360px, 100%);
            text-align: left;
        }
        .detail-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }
        .close {
            border: 0;
            background: transparent;
            cursor: pointer;
            font-size: 22px;
        }
        .detail-row {
            display: grid;
            grid-template-columns: 130px 1fr;
            gap: 14px;
            align-items: start;
        }
        .detail-img { min-height: 132px; }
        @media (max-width: 980px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { min-height: auto; }
            .logout-link { margin-top: 18px; }
            .stats, .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .report-grid, .grid-2 { grid-template-columns: 1fr; }
        }
        @media (max-width: 620px) {
            .content { padding: 10px; }
            .topbar, .toolbar, .page-head { align-items: flex-start; flex-direction: column; }
            .stats, .product-grid, .rec-grid, .report-small { grid-template-columns: 1fr; }
            .rec-main { grid-column: auto; }
            .detail-row { grid-template-columns: 1fr; }
            table { min-width: 640px; }
            .table-wrap { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <img class="brand-logo" src="/images/chils-logo.svg" alt="Chils">
                <div class="brand-text"><strong>Chils</strong><span>ADMIN PANEL</span></div>
            </div>
            <nav class="nav">
                <a class="{{ ($active ?? '') === 'dashboard' ? 'active' : '' }}" href="/admin"><span class="nav-icon">D</span>Dashboard</a>
                <a class="{{ ($active ?? '') === 'produk' ? 'active' : '' }}" href="/admin/produk"><span class="nav-icon">P</span>Produk</a>
                <a class="{{ ($active ?? '') === 'rekomendasi' ? 'active' : '' }}" href="/admin/rekomendasi"><span class="nav-icon">R</span>Rekomendasi Produk</a>
                <a class="{{ ($active ?? '') === 'pengguna' ? 'active' : '' }}" href="/admin/pengguna"><span class="nav-icon">U</span>Pengguna</a>
                <a class="{{ ($active ?? '') === 'laporan' ? 'active' : '' }}" href="/admin/laporan"><span class="nav-icon">L</span>Laporan</a>
            </nav>
            <button id="openLogout" class="logout-link" type="button"><span class="nav-icon">X</span>Logout</button>
        </aside>

        <main class="content">
            <header class="topbar">
                <div class="project"><span class="lamp">!</span> Skripsi Project: Sistem Rekomendasi Produk</div>
                <div class="top-actions"><span class="top-icon"></span><div class="avatar" id="avatar">A</div></div>
            </header>

            @yield('content')
        </main>
    </div>

    <div class="modal-backdrop" id="logoutModal">
        <div class="modal">
            <h2>Konfirmasi Logout</h2>
            <p>Apakah Anda yakin ingin keluar?</p>
            <div class="modal-actions">
                <button class="btn light" id="cancelLogout" type="button">Batal</button>
                <button class="btn" id="logout" type="button">Logout</button>
            </div>
        </div>
    </div>

    @yield('modals')

    <script>
        const token = localStorage.getItem('auth_token');
        const avatar = document.querySelector('#avatar');
        const logoutModal = document.querySelector('#logoutModal');
        const openLogout = document.querySelector('#openLogout');
        const cancelLogout = document.querySelector('#cancelLogout');
        const logoutButton = document.querySelector('#logout');

        async function authFetch(url, options = {}) {
            return fetch(url, {
                ...options,
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${token}`,
                    ...(options.headers || {}),
                },
            });
        }

        async function bootAdmin() {
            if (! token) {
                window.location.href = '/login';
                return;
            }

            const profile = await authFetch('/api/me');
            if (! profile.ok) {
                localStorage.clear();
                window.location.href = '/login';
                return;
            }

            const { user } = await profile.json();
            if (user.role !== 'admin') {
                window.location.href = '/pengguna';
                return;
            }

            avatar.textContent = user.name.charAt(0).toUpperCase();
        }

        openLogout.addEventListener('click', () => logoutModal.classList.add('show'));
        cancelLogout.addEventListener('click', () => logoutModal.classList.remove('show'));
        logoutModal.addEventListener('click', (event) => {
            if (event.target === logoutModal) logoutModal.classList.remove('show');
        });

        logoutButton.addEventListener('click', async () => {
            if (token) {
                await authFetch('/api/logout', { method: 'POST' });
            }
            localStorage.clear();
            window.location.href = '/login';
        });

        bootAdmin();
    </script>
    @yield('scripts')
</body>
</html>

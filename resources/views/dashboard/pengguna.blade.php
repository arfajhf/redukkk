<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/images/chils-logo.svg" type="image/svg+xml">
    <title>Dashboard Pengguna</title>
    <style>
        :root {
            --rose-50: #fff0f3;
            --rose-100: #f9dce2;
            --rose-300: #dfa1ad;
            --rose-500: #b76279;
            --ink: #171717;
            --muted: #6f5b62;
            --card: rgba(255, 255, 255, .88);
            --shadow: 0 16px 34px rgba(169, 84, 104, .18);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 94% 92%, rgba(235, 146, 166, .42) 0 9%, transparent 10%),
                radial-gradient(circle at 82% 8%, rgba(246, 195, 205, .55) 0 16%, transparent 17%),
                linear-gradient(120deg, #f2c2c8 0%, #fff9fb 46%, #ffdce6 100%);
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(#e6a9b5 1.7px, transparent 1.7px);
            background-size: 18px 18px;
            background-position: right 70px top 100px;
            opacity: .45;
        }
        .shell { position: relative; z-index: 1; display: grid; grid-template-columns: 305px minmax(0, 1fr); min-height: 100vh; }
        .sidebar { min-height: 100vh; padding: 38px 24px; background: linear-gradient(180deg, rgba(218, 156, 161, .78), rgba(224, 177, 181, .7)); border-radius: 0 18px 18px 0; }
        .brand { display: flex; align-items: center; gap: 12px; margin: 0 0 48px 0; font-size: 20px; font-weight: 900; }
        .brand-logo { width: 118px; height: auto; display: block; flex: 0 0 auto; }
        .brand-text { display: grid; gap: 2px; line-height: 1.05; }
        .brand-text strong { color: #8e4c61; font-size: 22px; }
        .brand-text span { color: #3d2a31; font-size: 13px; font-weight: 900; }
        .nav { display: grid; gap: 12px; }
        .nav a, .logout { display: flex; align-items: center; gap: 16px; width: 100%; min-height: 52px; border: 0; border-radius: 10px; background: transparent; color: #211a1d; cursor: pointer; font: inherit; font-size: 18px; padding: 0 18px; text-align: left; text-decoration: none; }
        .nav a.active { background: rgba(255, 245, 248, .72); color: #8e4c61; box-shadow: 0 12px 24px rgba(136, 74, 90, .14); }
        .logout { margin-top: 292px; font-weight: 500; }
        .content { min-width: 0; padding: 12px 16px 26px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; min-height: 76px; border-radius: 12px; background: rgba(255, 255, 255, .92); padding: 0 20px; box-shadow: var(--shadow); }
        .project { display: flex; align-items: center; gap: 14px; font-size: 20px; font-weight: 900; }
        .project span { font-size: 27px; }
        .top-actions { display: flex; align-items: center; gap: 24px; color: #b76279; font-size: 28px; }
        .avatar { width: 48px; height: 48px; border-radius: 50%; display: grid; place-items: center; background: #ffd3df; color: #d0708b; font-size: 24px; font-weight: 900; }
        h1 { margin: 30px 0 22px 8px; font-size: 30px; line-height: 1.1; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 22px; margin: 0 10px 20px; }
        .stat, .panel { border-radius: 15px; background: var(--card); box-shadow: var(--shadow); }
        .stat { display: flex; align-items: center; gap: 14px; min-height: 94px; padding: 18px; }
        .icon { width: 50px; height: 50px; border-radius: 12px; display: grid; place-items: center; background: linear-gradient(135deg, #f7cfd6, #d98898); box-shadow: inset 0 0 18px rgba(255,255,255,.4); color: #fff; font-size: 25px; }
        .label { margin: 0 0 4px; font-size: 15px; text-transform: uppercase; }
        .value { margin: 0; font-size: 28px; font-weight: 900; line-height: 1; }
        .value.small { max-width: 160px; font-size: 18px; line-height: 1.18; }
        .main-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; margin: 0 10px; }
        .panel { min-height: 246px; padding: 20px 18px; }
        .panel h2 { margin: 0 0 18px; font-size: 19px; text-transform: uppercase; }
        .line-chart { position: relative; height: 172px; padding: 12px 18px 0; background: linear-gradient(#0000 31%, rgba(169, 84, 104, .12) 32%, #0000 33%), linear-gradient(#0000 63%, rgba(169, 84, 104, .12) 64%, #0000 65%); }
        .line-chart svg { width: 100%; height: 126px; overflow: visible; }
        .months { display: grid; grid-template-columns: repeat(3, 1fr); color: #111; font-size: 16px; padding: 2px 0 0; }
        .months span:nth-child(2) { text-align: center; }
        .months span:nth-child(3) { text-align: right; }
        .bars { height: 174px; display: flex; align-items: flex-end; justify-content: space-around; gap: 18px; padding: 0 6px; }
        .bar { width: 42px; border-radius: 6px; background: linear-gradient(180deg, #e9aab3, #f3d2d6); box-shadow: inset 0 1px 0 rgba(255,255,255,.55); }
        .summary { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; min-height: auto; }
        .summary-item { border-radius: 14px; background: rgba(255, 238, 243, .72); padding: 18px; }
        .summary-item strong { display: block; margin-bottom: 8px; font-size: 24px; }
        .summary-item p { margin: 0; color: var(--muted); line-height: 1.5; }
        @media (max-width: 1100px) {
            .shell { grid-template-columns: 1fr; }
            .sidebar { min-height: auto; border-radius: 0; }
            .logout { margin-top: 20px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 720px) {
            .content { padding: 12px; }
            .topbar, .stats, .main-grid { margin-left: 0; margin-right: 0; }
            .topbar { align-items: flex-start; flex-direction: column; padding: 18px; }
            .stats, .main-grid, .summary { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <img class="brand-logo" src="/images/chils-logo.svg" alt="Chils">
                <div class="brand-text"><strong>Chils</strong><span>USER PANEL</span></div>
            </div>
            <nav class="nav">
                <a class="active" href="/pengguna">⌂ Dashboard</a>
                <a href="#">□ Produk</a>
                <a href="#">◎ Rekomendasi Produk</a>
                <a href="#">▤ Laporan</a>
            </nav>
            <button id="logout" class="logout" type="button">↪ Logout</button>
        </aside>

        <main class="content">
            <header class="topbar">
                <div class="project"><span>💡</span> Skripsi Project: Sistem Rekomendasi Produk</div>
                <div class="top-actions">
                    <span>♧</span>
                    <div class="avatar" id="avatar">P</div>
                </div>
            </header>

            <h1>Dashboard Pengguna</h1>

            <section class="stats">
                <article class="stat"><div class="icon">◇</div><div><p class="label">Total Produk</p><p class="value">120</p></div></article>
                <article class="stat"><div class="icon">♡</div><div><p class="label">Favorit</p><p class="value">24</p></div></article>
                <article class="stat"><div class="icon">▣</div><div><p class="label">Transaksi</p><p class="value">86</p></div></article>
                <article class="stat"><div class="icon">☆</div><div><p class="label">Produk Terlaris</p><p class="value small">Chils Body Lotion</p></div></article>
            </section>

            <section class="main-grid">
                <article class="panel">
                    <h2>Penjualan Bulanan</h2>
                    <div class="line-chart">
                        <svg viewBox="0 0 520 120" preserveAspectRatio="none" aria-hidden="true">
                            <defs>
                                <linearGradient id="fill" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0" stop-color="#e9aab3" stop-opacity=".36"/>
                                    <stop offset="1" stop-color="#fff" stop-opacity=".1"/>
                                </linearGradient>
                            </defs>
                            <path d="M20 86 L220 62 L500 14 L500 120 L20 120 Z" fill="url(#fill)"/>
                            <path d="M20 86 L220 62 L500 14" fill="none" stroke="#dfa1ad" stroke-width="4"/>
                            <g fill="#fff" stroke="#dfa1ad" stroke-width="4">
                                <circle cx="20" cy="86" r="7"/><circle cx="220" cy="62" r="7"/><circle cx="500" cy="14" r="7"/>
                            </g>
                            <g fill="#111" font-size="18" font-family="Arial, sans-serif">
                                <text x="4" y="75">120</text><text x="202" y="50">150</text><text x="486" y="0">210</text>
                            </g>
                        </svg>
                        <div class="months"><span>Jan</span><span>Feb</span><span>Mar</span></div>
                    </div>
                </article>

                <article class="panel">
                    <h2>Produk Terlaris</h2>
                    <div class="bars" aria-hidden="true">
                        <span class="bar" style="height: 70%"></span>
                        <span class="bar" style="height: 46%"></span>
                        <span class="bar" style="height: 82%"></span>
                        <span class="bar" style="height: 58%"></span>
                        <span class="bar" style="height: 75%"></span>
                        <span class="bar" style="height: 98%"></span>
                    </div>
                </article>

                <article class="panel summary">
                    <div class="summary-item"><strong>35%</strong><p>Kontribusi penjualan dari Chils Body Lotion bulan ini.</p></div>
                    <div class="summary-item"><strong>+18%</strong><p>Pertumbuhan transaksi dibanding periode sebelumnya.</p></div>
                    <div class="summary-item"><strong>92%</strong><p>Data rekomendasi aktif dan siap dipakai untuk analisis produk.</p></div>
                </article>
            </section>
        </main>
    </div>

    <script>
        const token = localStorage.getItem('auth_token');
        const logoutButton = document.querySelector('#logout');
        const avatar = document.querySelector('#avatar');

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

        async function boot() {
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
            if (user.role === 'admin') {
                window.location.href = '/admin';
                return;
            }

            avatar.textContent = user.name.charAt(0).toUpperCase();
        }

        logoutButton.addEventListener('click', async () => {
            if (token) {
                await authFetch('/api/logout', { method: 'POST' });
            }
            localStorage.clear();
            window.location.href = '/login';
        });

        boot();
    </script>
</body>
</html>

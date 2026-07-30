@extends('layouts.admin-panel')

@section('title', 'Laporan')

@section('content')
    <div class="page-head">
        <h1>Laporan</h1>
        <div>
            <button class="btn" type="button" onclick="window.print()">Unduh PDF</button>
            <button class="btn" type="button">Unduh Excel</button>
        </div>
    </div>

    <section class="report-grid">
        <!-- 1. Grafik Penjualan Bulanan -->
        <article class="card panel">
            <h2>Penjualan Bulanan</h2>
            <div class="line-chart">
                <svg viewBox="0 0 520 120" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="laporanFill" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#e9aab3" stop-opacity=".36"/>
                            <stop offset="1" stop-color="#fff" stop-opacity=".1"/>
                        </linearGradient>
                    </defs>
                    <path d="M20 86 L220 62 L500 14 L500 120 L20 120 Z" fill="url(#laporanFill)"/>
                    <path d="M20 86 L220 62 L500 14" fill="none" stroke="#dfa1ad" stroke-width="4"/>
                    <g fill="#fff" stroke="#dfa1ad" stroke-width="4">
                        <circle cx="20" cy="86" r="7"/>
                        <circle cx="220" cy="62" r="7"/>
                        <circle cx="500" cy="14" r="7"/>
                    </g>
                    <!-- Teks Angka Dinamis Penjualan -->
                    <g fill="#111" font-size="18" font-family="Arial, sans-serif">
                        <text x="4" y="75">{{ $monthlySales['Jan'] }}</text>
                        <text x="202" y="50">{{ $monthlySales['Feb'] }}</text>
                        <text x="486" y="25">{{ $monthlySales['Mar'] }}</text>
                    </g>
                </svg>
                <div class="months">
                    <span>Jan</span>
                    <span>Feb</span>
                    <span>Mar</span>
                </div>
            </div>
        </article>

        <!-- 2. Grafik Inventory (Produk Masuk per Bulan) -->
        <article class="card panel">
            <div class="toolbar">
                <h2>Inventory</h2>
                <select class="select">
                    <option>Semua Data</option>
                </select>
            </div>
            <div class="line-chart">
                <svg viewBox="0 0 520 120" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M20 86 L220 62 L500 14 L500 120 L20 120 Z" fill="#f7dce2"/>
                    <path d="M20 86 L220 62 L500 14" fill="none" stroke="#dfa1ad" stroke-width="4"/>
                    <g fill="#fff" stroke="#dfa1ad" stroke-width="4">
                        <circle cx="20" cy="86" r="7"/>
                        <circle cx="220" cy="62" r="7"/>
                        <circle cx="500" cy="14" r="7"/>
                    </g>
                    <!-- Teks Angka Dinamis Inventory -->
                    <g fill="#111" font-size="18" font-family="Arial, sans-serif">
                        <text x="4" y="75">{{ $monthlyInventory['Jan'] }}</text>
                        <text x="202" y="50">{{ $monthlyInventory['Feb'] }}</text>
                        <text x="486" y="25">{{ $monthlyInventory['Mar'] }}</text>
                    </g>
                </svg>
                <div class="months">
                    <span>Jan</span>
                    <span>Feb</span>
                    <span>Mar</span>
                </div>
            </div>
        </article>
    </section>

    <!-- 3. Marketing Terlaris / Analisis Kategori Bar Chart -->
    <section class="report-small">
        <article class="card panel">
            <h2>Marketing Terlaris (Skor Kategori)</h2>
            <div class="bars" aria-hidden="true">
                @forelse($marketingBar as $m)
                    @php
                        // Menghitung persentase tinggi bar berdasarkan skor_fuzzy
                        $height = min(100, max(15, (float)($m['skor_fuzzy'] ?? 0)));
                    @endphp
                    <span class="bar" style="height: {{ $height }}%" title="{{ $m['kategori'] }}: {{ $m['skor_fuzzy'] }}"></span>
                @empty
                    <span class="bar" style="height: 46%"></span>
                    <span class="bar" style="height: 58%"></span>
                    <span class="bar" style="height: 70%"></span>
                @endforelse
            </div>
        </article>
    </section>
@endsection

@extends('layouts.admin-panel')

@section('title', 'Admin Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <section class="stats">
        <article class="card stat">
            <div class="stat-icon">P</div>
            <div>
                <p class="label">Total Produk</p>
                <p class="value">{{ number_format($totalProduk) }}</p>
            </div>
        </article>

        <article class="card stat">
            <div class="stat-icon">U</div>
            <div>
                <p class="label">Total Pengguna</p>
                <p class="value">{{ number_format($totalPengguna) }}</p>
            </div>
        </article>

        <article class="card stat">
            <div class="stat-icon">S</div>
            <div>
                <p class="label">Total Penjualan</p>
                <p class="value">{{ number_format($totalPenjualan) }}</p>
            </div>
        </article>

        {{-- Card Rekomendasi Teratas dari API Fuzzy --}}
        <article class="card stat">
            <div class="stat-icon">*</div>
            <div>
                <p class="label">Rekomendasi Teratas</p>
                <p class="value small" title="{{ $kategoriTeratas }} (Skor: {{ $skorTertinggi }})">
                    {{ $kategoriTeratas }}
                </p>
            </div>
        </article>
    </section>

    <section class="grid-2">
        <!-- 1. Penjualan Bulanan (Line Chart Dynamic Text) -->
        <article class="card panel">
            <h2>Penjualan Bulanan</h2>
            <div class="line-chart">
                <svg viewBox="0 0 520 120" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="dashboardFill" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0" stop-color="#e9aab3" stop-opacity=".36"/>
                            <stop offset="1" stop-color="#fff" stop-opacity=".1"/>
                        </linearGradient>
                    </defs>
                    <path d="M20 86 L220 62 L500 14 L500 120 L20 120 Z" fill="url(#dashboardFill)"/>
                    <path d="M20 86 L220 62 L500 14" fill="none" stroke="#dfa1ad" stroke-width="4"/>
                    <g fill="#fff" stroke="#dfa1ad" stroke-width="4">
                        <circle cx="20" cy="86" r="7"/>
                        <circle cx="220" cy="62" r="7"/>
                        <circle cx="500" cy="14" r="7"/>
                    </g>
                    <!-- Angka Penjualan Dinamis Jan, Feb, Mar -->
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

        <!-- 2. Produk/Kategori Terlaris (Dynamic Bar Chart) -->
        <article class="card panel">
            <h2>Analisis Kategori (Skor Fuzzy)</h2>
            <div class="bars" aria-hidden="true">
                @forelse($topCategories as $cat)
                    @php
                        // Menghitung persen tinggi bar berdasarkan skor_fuzzy (asumsi max skor 100)
                        $height = min(100, max(15, (float)($cat['skor_fuzzy'] ?? 0)));
                    @endphp
                    <span class="bar" style="height: {{ $height }}%" title="{{ $cat['kategori'] }}: {{ $cat['skor_fuzzy'] }}"></span>
                @empty
                    <span class="bar" style="height: 20%"></span>
                    <span class="bar" style="height: 40%"></span>
                    <span class="bar" style="height: 60%"></span>
                @endforelse
            </div>
        </article>
    </section>
@endsection

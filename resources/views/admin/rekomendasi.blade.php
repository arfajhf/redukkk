@extends('layouts.admin-panel')

@section('title', 'Rekomendasi Produk')

@section('content')
    <div class="page-head">
        <h1>Rekomendasi Produk</h1>
    </div>

    <section class="rec-grid">
        <article class="card panel rec-main">

            <h2>Top 3 Rekomendasi Produksi</h2>

            @forelse($rekomendasi as $index => $item)
                @php
                    // Persentase progress dari skor fuzzy (0 - 100)
                    $progress = min(100, round($item['skor_fuzzy'] * 100));
                @endphp

                <div class="rec-row">

                    <div>
                        <span class="rank">{{ $index + 1 }}</span>

                        <strong>{{ $item['kategori'] }}</strong>

                        <br>

                        {{-- <small>
                            {{ $item['Rekomendasi Fuzzy'] }}
                        </small> --}}
                    </div>

                    <div style="flex:1; margin:0 20px;">
                        <div class="progress">
                            <span style="width: {{ $progress }}%"></span>
                        </div>
                    </div>

                    <strong>
                        {{ number_format($item['skor_fuzzy'], 2) }}
                    </strong>

                </div>

            @empty

                <p>Tidak ada data rekomendasi.</p>
            @endforelse

        </article>
    </section>

@endsection

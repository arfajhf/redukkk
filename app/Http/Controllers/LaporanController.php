<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


class LaporanController extends Controller
{
    public function index()
    {
        // 1. DATA PENJUALAN BULANAN (Dari API Pesanan)
        $monthlySales = ['Jan' => 0, 'Feb' => 0, 'Mar' => 0];

        try {
            $resPesanan = Http::withoutVerifying()->timeout(10)->get('http://localhost/simulasi/pesanan.php');
            if ($resPesanan->successful()) {
                $dataPesanan = $resPesanan->json()['data'] ?? [];

                foreach ($dataPesanan as $pesanan) {
                    if (isset($pesanan['created_at'])) {
                        $monthNum = date('n', strtotime($pesanan['created_at']));
                        if ($monthNum == 1) $monthlySales['Jan']++;
                        elseif ($monthNum == 2) $monthlySales['Feb']++;
                        elseif ($monthNum == 3) $monthlySales['Mar']++;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('API Pesanan Laporan Error: ' . $e->getMessage());
        }

        // 2. DATA INVENTORY / PRODUK MASUK PER BULAN (Dari API Produk)
        $monthlyInventory = ['Jan' => 0, 'Feb' => 0, 'Mar' => 0];

        try {
            $resProduk = Http::withoutVerifying()->timeout(10)->get('https://produk.analyzer.web.id/produk.php');
            if ($resProduk->successful()) {
                $dataProduk = $resProduk->json()['data'] ?? [];

                foreach ($dataProduk as $produk) {
                    if (isset($produk['created_at'])) {
                        $monthNum = date('n', strtotime($produk['created_at']));
                        if ($monthNum == 1) $monthlyInventory['Jan']++;
                        elseif ($monthNum == 2) $monthlyInventory['Feb']++;
                        elseif ($monthNum == 3) $monthlyInventory['Mar']++;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('API Produk Laporan Error: ' . $e->getMessage());
        }

        // 3. DATA MARKETING / ANALISIS KATEGORI (Dari API Analisis Fuzzy)
        $marketingBar = [];

        try {
            $resAnalisis = Http::withoutVerifying()->timeout(10)->get('https://produk.analyzer.web.id/analisis_kategori.php');
            if ($resAnalisis->successful()) {
                $dataAnalisis = collect($resAnalisis->json()['data'] ?? []);
                // Ambil 6 kategori teratas berdasarkan skor fuzzy
                $marketingBar = $dataAnalisis->sortByDesc(fn($i) => (float)($i['skor_fuzzy'] ?? 0))->take(6)->values();
            }
        } catch (\Exception $e) {
            Log::error('API Analisis Laporan Error: ' . $e->getMessage());
        }

        return view('admin.laporan', [
            'monthlySales'     => $monthlySales,
            'monthlyInventory' => $monthlyInventory,
            'marketingBar'      => $marketingBar,
        ]);
    }
}

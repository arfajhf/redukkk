<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        // 1. TOTAL PENGGUNA
        try {
            $totalPengguna = User::count();
        } catch (\Exception $e) {
            $totalPengguna = 0;
        }

        // 2. DATA PRODUK & TOTAL PRODUK
        $totalProduk = 0;
        $listProduk = [];
        try {
            $resProduk = Http::withoutVerifying()->timeout(10)->get('https://produk.analyzer.web.id/produk.php');
            if ($resProduk->successful()) {
                $jsonProduk = $resProduk->json();
                $listProduk = $jsonProduk['data'] ?? [];
                $totalProduk = $jsonProduk['total'] ?? count($listProduk);
            }
        } catch (\Exception $e) {
            Log::error('API Produk Error: ' . $e->getMessage());
        }

        // 3. DATA PESANAN, TOTAL PENJUALAN, & PENJUALAN BULANAN
        $totalPenjualan = 0;
        $monthlySales = ['Jan' => 0, 'Feb' => 0, 'Mar' => 0];

        try {
            $resPesanan = Http::withoutVerifying()->timeout(10)->get('http://localhost/simulasi/pesanan.php');
            if ($resPesanan->successful()) {
                $jsonPesanan = $resPesanan->json();
                $dataPesanan = $jsonPesanan['data'] ?? [];
                $totalPenjualan = $jsonPesanan['total'] ?? count($dataPesanan);

                // Kelompokkan pesanan berdasarkan bulan (Jan, Feb, Mar)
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
            Log::error('API Pesanan Error: ' . $e->getMessage());
        }

        // 4. REKOMENDASI TERATAS & DATA UNTUK BAR CHART
        $kategoriTeratas = 'Tidak Ada Data';
        $skorTertinggi   = 0;
        $topCategories   = [];

        try {
            $resAnalisis = Http::withoutVerifying()->timeout(10)->get('https://produk.analyzer.web.id/analisis_kategori.php');
            if ($resAnalisis->successful()) {
                $dataAnalisis = collect($resAnalisis->json()['data'] ?? []);

                // Ambil data teratas untuk card
                $topItem = $dataAnalisis->sortByDesc(fn($i) => (float)($i['skor_fuzzy'] ?? 0))->first();
                if ($topItem) {
                    $kategoriTeratas = $topItem['kategori'];
                    $skorTertinggi   = $topItem['skor_fuzzy'];
                }

                // Ambil 6 kategori teratas untuk bar chart
                $topCategories = $dataAnalisis->sortByDesc(fn($i) => (float)($i['skor_fuzzy'] ?? 0))->take(6)->values();
            }
        } catch (\Exception $e) {
            Log::error('API Analisis Error: ' . $e->getMessage());
        }

        return view('dashboard.admin', [
            'totalProduk'     => $totalProduk,
            'totalPengguna'   => $totalPengguna,
            'totalPenjualan'  => $totalPenjualan,
            'kategoriTeratas' => $kategoriTeratas,
            'skorTertinggi'   => $skorTertinggi,
            'monthlySales'    => $monthlySales,
            'topCategories'   => $topCategories,
        ]);
    }
}

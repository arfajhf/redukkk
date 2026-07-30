<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RekomendasiController extends Controller
{
    public function index()
    {
        try {
            // Gunakan withoutVerifying() untuk menghindari SSL Certificate Error saat di localhost
            $response = Http::withoutVerifying()
                ->timeout(10)
                ->get('https://produk.analyzer.web.id/analisis_kategori.php');

            // Cek apakah HTTP Request gagal
            if ($response->failed()) {
                dd('Request ke API Gagal dengan Status Code: ' . $response->status(), $response->body());
            }

            $json = $response->json();

            // Cek struktur response JSON
            if (!isset($json['data'])) {
                dd('Key "data" tidak ditemukan pada response API:', $json);
            }

            $data = collect($json['data']);

            $rekomendasi = $data
                ->sortByDesc(function ($item) {
                    return (float) ($item['skor_fuzzy'] ?? 0);
                })
                ->take(3)
                ->values();

            return view('admin.rekomendasi', [
                'rekomendasi' => $rekomendasi,
                'active'      => 'rekomendasi'
            ]);

        } catch (\Exception $e) {
            // Tangkap exception jika ada konesi/cURL error
            dd('Terjadi Exception Error:', $e->getMessage());
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProdukController extends Controller
{
    public function produk(Request $request)
    {
        $response = Http::get('https://produk.analyzer.web.id/produk.php');

        if ($response->failed()) {
            return back()->with('error', 'Gagal mengambil data API');
        }

        $produk = $response->json()['data'];

        return view('admin.produk', [
            'produk' => $produk,
            'active' => 'produk',
        ]);
    }
}

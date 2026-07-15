<?php

namespace App\Http\Controllers;

use App\Data\ProdukData;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $Produk = produkData::unggulan();
        return view('beranda', compact('Produk'));
    }

    public function tentang()
    {
        return view('tentang');
    }
}

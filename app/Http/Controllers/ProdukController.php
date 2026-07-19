<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function list()
    {
        $produks = Produk::all();

        return view('produk.list', compact('produks'));
    }
}

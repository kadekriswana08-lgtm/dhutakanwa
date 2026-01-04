<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Fungsi untuk membaca file JSON
    private function getProducts()
    {
        $json = file_get_contents(public_path('data/produk.json'));
        return json_decode($json, true);
    }

    // Halaman utama
    public function index()
    {
        $products = $this->getProducts();
        return view('home', compact('products'));
    }

    // Detail produk
    public function show($id)
    {
        $products = $this->getProducts();
        $product = collect($products)->firstWhere('id', $id);

        return view('detail', compact('product'));
    }

    // Tambah ke keranjang
    public function addToCart(Request $request, $id)
    {
        $products = $this->getProducts();
        $product = collect($products)->firstWhere('id', $id);

        $cart = session()->get('cart', []);
        $cart[$id] = $product;
        session()->put('cart', $cart);

        return redirect('/cart')->with('success', 'Produk ditambahkan ke keranjang!');
    }

    // Halaman keranjang
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    // Hapus dari keranjang
    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
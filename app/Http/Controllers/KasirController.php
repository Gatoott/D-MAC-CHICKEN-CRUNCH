<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;   // tambahkan baris ini

class KasirController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();

        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        $pajak = $subtotal * 0.10;
        $totalAkhir = $subtotal + $pajak;

        return view('kasir', compact('products', 'categories', 'cart', 'subtotal', 'pajak', 'totalAkhir'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "qty" => 1,
                "price" => $product->price
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }
}
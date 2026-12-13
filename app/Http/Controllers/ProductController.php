<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Daftar jenis barang (produk terdaftar).
     */
    public function index(Request $request)
    {
        $products = Product::query()
            ->search($request->input('search'))
            ->when($request->input('unit'), fn ($q, $unit) => $q->where('unit', $unit))
            ->stockStatus($request->input('stock_status'))
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $units = Product::query()->select('unit')->distinct()->orderBy('unit')->pluck('unit');

        return view('products.index', compact('products', 'units'));
    }

    /**
     * Form tambah jenis barang baru.
     */
    public function create()
    {
        return view('products.create', [
            'suggestedCode' => $this->nextCode(),
            'units'         => Product::query()->select('unit')->distinct()->orderBy('unit')->pluck('unit'),
        ]);
    }

    /**
     * Simpan jenis barang baru. Stok awal selalu 0; stok bertambah lewat transaksi Barang Masuk.
     */
    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated() + ['stock' => 0]);

        $message = "Barang {$product->code} - {$product->name} berhasil ditambahkan.";

        if ($request->input('action') === 'save_new') {
            return redirect()->route('products.create')->with('success', $message);
        }

        return redirect()->route('products.index')->with('success', $message);
    }

    /**
     * Saran kode berikutnya berdasarkan nomor terbesar format BRG-### (mis. BRG-006).
     */
    private function nextCode(): string
    {
        $max = 0;

        foreach (Product::where('code', 'like', 'BRG-%')->pluck('code') as $code) {
            if (preg_match('/^BRG-(\d+)$/', $code, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        return 'BRG-' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }
}

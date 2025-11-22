<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id', 
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::find($request->product_id);

        if ($product->stock < $request->quantity) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok tidak mencukupi',
                'sisa_stok' => $product->stock
            ], 400);
        }

        $totalprice = $request->quantity * $product->price;

        $transaction = Transaction::create([
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'total_price' => $totalprice
        ]);

        $product->decrement('stock', $request->quantity);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi berhasil',
            'data' => $transaction
        ], 200);
    }
}

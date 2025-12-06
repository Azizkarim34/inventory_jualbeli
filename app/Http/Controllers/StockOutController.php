<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    public function index()
    {
        $stockOuts = StockOut::with(['product', 'user'])->latest()->paginate(15);
        return view('stock-out.index', compact('stockOuts'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('stock-out.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->stock < $validated['quantity']) {
            return back()->withErrors('Stok tidak cukup');
        }

        $validated['user_id'] = auth()->id();

        StockOut::create($validated);
        $product->decrement('stock', $validated['quantity']);

        return redirect()->route('stock-out.index')->with('success', 'Stok keluar berhasil dicatat');
    }

    public function show(StockOut $stockOut)
    {
        return view('stock-out.show', compact('stockOut'));
    }

    public function destroy(StockOut $stockOut)
    {
        $stockOut->product->increment('stock', $stockOut->quantity);
        $stockOut->delete();
        return redirect()->route('stock-out.index')->with('success', 'Stok keluar berhasil dihapus');
    }
}

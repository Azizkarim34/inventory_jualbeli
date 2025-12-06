<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['product', 'user'])->latest()->paginate(15);
        return view('stock-in.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock-in.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        StockIn::create($validated);

        $product = Product::findOrFail($validated['product_id']);
        $product->increment('stock', $validated['quantity']);

        return redirect()->route('stock-in.index')->with('success', 'Stok masuk berhasil dicatat');
    }

    public function show(StockIn $stockIn)
    {
        return view('stock-in.show', compact('stockIn'));
    }

    public function destroy(StockIn $stockIn)
    {
        $stockIn->product->decrement('stock', $stockIn->quantity);
        $stockIn->delete();
        return redirect()->route('stock-in.index')->with('success', 'Stok masuk berhasil dihapus');
    }
}

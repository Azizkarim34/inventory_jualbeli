<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = auth()->user()->purchases()->latest()->paginate(10);
        return view('purchases.index', compact('purchases'));
    }

    public function show(Purchase $purchase)
    {
        // Hanya user pemilik atau admin yang bisa view
        if (auth()->user()->id !== $purchase->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }
        return view('purchases.show', compact('purchase'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $totalAmount = 0;
        $purchase = Purchase::create([
            'user_id' => auth()->id(),
            'total_amount' => 0,
            'status' => 'completed'
        ]);

        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);

            if ($product->stock < $item['quantity']) {
                $purchase->delete();
                return back()->withErrors("Stok {$product->name} tidak cukup");
            }

            $itemTotal = $product->price * $item['quantity'];
            $totalAmount += $itemTotal;

            $purchase->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ]);

            $product->decrement('stock', $item['quantity']);
        }

        $purchase->update(['total_amount' => $totalAmount]);
        return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian berhasil');
    }
}

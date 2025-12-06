<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $totalPurchases = Purchase::count();
        $totalSales = Purchase::sum('total_amount');
        $recentPurchases = Purchase::with('user')->latest()->limit(5)->get();
        $lowStockProducts = Product::where('stock', '<', 10)->get();

        return view('dashboard', [
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'totalPurchases' => $totalPurchases,
            'totalSales' => $totalSales,
            'recentPurchases' => $recentPurchases,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $query = Purchase::query();

        if ($fromDate) {
            $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $purchases = $query->with(['user'])->latest()->paginate(15);

        $totalRevenue = $query->sum('total_amount');
        $totalTransactions = $query->count();
        $totalItems = $query->with('items')->get()->sum(function ($purchase) {
            return $purchase->items->sum('quantity');
        });

        $topProducts = Product::withCount('purchaseItems')->orderBy('purchase_items_count', 'desc')->limit(5)->get();

        $stockInOut = [
            'stock_in' => StockIn::count(),
            'stock_out' => StockOut::count(),
        ];

        return view('reports.index', compact(
            'purchases',
            'totalRevenue',
            'totalTransactions',
            'totalItems',
            'topProducts',
            'stockInOut',
            'fromDate',
            'toDate'
        ));
    }

    public function show(Purchase $report)
    {
        return view('reports.show', ['purchase' => $report]);
    }
}

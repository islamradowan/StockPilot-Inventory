<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalValue = Product::sum(DB::raw('price * quantity'));
        $lowStockCount = Product::whereColumn('quantity', '<=', 'min_stock_level')->count();
        $outOfStockCount = Product::where('quantity', 0)->count();
        $recentTransactions = StockTransaction::with('product')
            ->latest()
            ->take(10)
            ->get();
        $lowStockItems = Product::with(['category', 'supplier'])
            ->whereColumn('quantity', '<=', 'min_stock_level')
            ->orderBy('quantity', 'asc')
            ->take(10)
            ->get();
        $topProducts = Product::orderBy('quantity', 'desc')->take(5)->get();

        return response()->json([
            'total_products' => $totalProducts,
            'total_categories' => $totalCategories,
            'total_inventory_value' => $totalValue,
            'low_stock_count' => $lowStockCount,
            'out_of_stock_count' => $outOfStockCount,
            'recent_transactions' => $recentTransactions,
            'low_stock_items' => $lowStockItems,
            'top_products' => $topProducts,
        ]);
    }
}

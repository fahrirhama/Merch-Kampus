<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    $totalProducts = Product::count();
    $totalStock = (int) Product::sum('stock');
    $lowStock = Product::where('stock', '<=', 5)->orderBy('stock')->take(5)->get();
    $lowStockCount = $lowStock->count();
    $lowStockProducts = $lowStockCount;
    $featuredProducts = Product::where('is_featured', true)->count();
    $inventoryValue = (int) Product::selectRaw('COALESCE(SUM(price * stock), 0) as total')->value('total');
    $recentProducts = Product::latest()->take(5)->get();
    $products = $recentProducts;

    return view('admin.dashboard', compact(
        'totalProducts',
        'totalStock',
        'lowStock',
        'lowStockCount',
        'lowStockProducts',
        'featuredProducts',
        'inventoryValue',
        'recentProducts',
        'products'
    ));
}   
}
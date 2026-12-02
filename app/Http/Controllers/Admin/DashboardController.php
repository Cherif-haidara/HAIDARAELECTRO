<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'published_products' => Product::where('status', 'published')->count(),
            'categories' => Category::count(),
            'brands' => Brand::count(),
            'warehouses' => Warehouse::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandSection;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\ServiceImage;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            // المنتجات
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'total_categories' => Category::count(),
            'low_stock' => Product::where('stock', '<', 10)->count(),
            
            // الوكالات
            'total_brands' => Brand::count(),
            'active_brands' => Brand::active()->count(),
            'total_sections' => BrandSection::count(),
            'sections_with_pdf' => BrandSection::whereNotNull('pdf_file')->count(),
            
            // الخدمات
            'total_services' => Service::count(),
            'active_services' => Service::active()->count(),
            'total_service_images' => ServiceImage::count(),
        ];

        $recentProducts = Product::with('category')->latest()->take(5)->get();
        $recentBrands = Brand::withCount('sections')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentProducts', 'recentBrands'));
    }
}
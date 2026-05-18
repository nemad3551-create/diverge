<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use App\Models\BrandSection;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->withCount('products')->take(8)->get();
        $featuredProducts = Product::active()->featured()->with('category')->take(8)->get();
        $latestProducts = Product::active()->with('category')->latest()->take(8)->get();
        $brands = Brand::active()->featured()->with('activeSections')->orderBy('order')->get();
        $services = Service::active()->orderBy('order')->get();

        return view('home', compact('categories', 'featuredProducts', 'latestProducts', 'brands', 'services'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function brands()
    {
        $brands = Brand::active()->orderBy('order')->get();
        return view('brands.index', compact('brands'));
    }

    public function brandShow($slug)
    {
        $brand = Brand::active()->where('slug', $slug)->with('activeSections')->firstOrFail();
        return view('brands.show', compact('brand'));
    }

    public function downloadPdf($id)
    {
        $section = BrandSection::findOrFail($id);
        
        if (!$section->pdf_file || !Storage::disk('public')->exists($section->pdf_file)) {
            return back()->with('error', 'الملف غير متوفر حالياً');
        }
        
        return Storage::disk('public')->download($section->pdf_file, $section->name . '.pdf');
    }

    public function services()
    {
        $services = Service::active()->orderBy('order')->get();
        return view('services.index', compact('services'));
    }

    public function serviceShow($slug)
    {
        $service = Service::active()->where('slug', $slug)->with('images')->firstOrFail();
        return view('services.show', compact('service'));
    }
}
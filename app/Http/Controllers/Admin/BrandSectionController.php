<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandSectionController extends Controller
{
    public function index()
    {
        $sections = BrandSection::with('brand')->orderBy('brand_id')->orderBy('order')->paginate(15);
        return view('admin.brand-sections.index', compact('sections'));
    }

    public function create()
    {
        $brands = Brand::active()->get();
        return view('admin.brand-sections.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|mimes:pdf|max:20480', // 20MB
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('pdf_file')) {
            $data['pdf_file'] = $request->file('pdf_file')->store('brand-pdfs', 'public');
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('brand-sections', 'public');
        }

        $data['is_active'] = $request->has('is_active');
        $data['order'] = $request->order ?? 0;

        BrandSection::create($data);

        return redirect()->route('admin.brand-sections.index')->with('success', 'تم إضافة القسم بنجاح');
    }

    public function edit(BrandSection $brandSection)
    {
        $brands = Brand::active()->get();
        return view('admin.brand-sections.edit', compact('brandSection', 'brands'));
    }

    public function update(Request $request, BrandSection $brandSection)
    {
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|mimes:pdf|max:20480',
            'image' => 'nullable|image|max:2048',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($brandSection->pdf_file) Storage::disk('public')->delete($brandSection->pdf_file);
            $data['pdf_file'] = $request->file('pdf_file')->store('brand-pdfs', 'public');
        }

        if ($request->hasFile('image')) {
            if ($brandSection->image) Storage::disk('public')->delete($brandSection->image);
            $data['image'] = $request->file('image')->store('brand-sections', 'public');
        }

        $data['is_active'] = $request->has('is_active');
        $data['order'] = $request->order ?? 0;

        $brandSection->update($data);

        return redirect()->route('admin.brand-sections.index')->with('success', 'تم تحديث القسم بنجاح');
    }

    public function destroy(BrandSection $brandSection)
    {
        if ($brandSection->pdf_file) Storage::disk('public')->delete($brandSection->pdf_file);
        if ($brandSection->image) Storage::disk('public')->delete($brandSection->image);
        $brandSection->delete();
        return redirect()->route('admin.brand-sections.index')->with('success', 'تم حذف القسم بنجاح');
    }
}
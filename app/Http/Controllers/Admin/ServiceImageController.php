<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceImageController extends Controller
{
    public function index()
    {
        $images = ServiceImage::with('service')->orderBy('service_id')->orderBy('order')->paginate(20);
        return view('admin.service-images.index', compact('images'));
    }

    public function create()
    {
        $services = Service::active()->get();
        return view('admin.service-images.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'images.*' => 'required|image|max:5120',
            'caption' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                ServiceImage::create([
                    'service_id' => $request->service_id,
                    'image' => $file->store('services', 'public'),
                    'caption' => $request->caption,
                    'order' => 0,
                ]);
            }
        }

        return redirect()->route('admin.service-images.index')->with('success', 'تم رفع الصور');
    }

    public function destroy(ServiceImage $serviceImage)
    {
        if ($serviceImage->image) {
            Storage::disk('public')->delete($serviceImage->image);
        }
        $serviceImage->delete();
        return redirect()->route('admin.service-images.index')->with('success', 'تم الحذف');
    }
}
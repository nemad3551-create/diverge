<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::withCount('images')->orderBy('order')->paginate(15);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:services,name',
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'icon' => 'nullable|string|max:10',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $features = [];
        if ($request->has('feature_title')) {
            foreach ($request->feature_title as $i => $title) {
                if (!empty($title)) {
                    $features[] = [
                        'title' => $title,
                        'description' => $request->feature_description[$i] ?? '',
                        'icon' => $request->feature_icon[$i] ?? '⭐',
                    ];
                }
            }
        }
        $data['features'] = $features;
        $data['is_active'] = $request->has('is_active');

        Service::create($data);
        return redirect()->route('admin.services.index')->with('success', 'تمت إضافة الخدمة');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:services,name,' . $service->id,
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'full_description' => 'nullable|string',
            'icon' => 'nullable|string|max:10',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $features = [];
        if ($request->has('feature_title')) {
            foreach ($request->feature_title as $i => $title) {
                if (!empty($title)) {
                    $features[] = [
                        'title' => $title,
                        'description' => $request->feature_description[$i] ?? '',
                        'icon' => $request->feature_icon[$i] ?? '⭐',
                    ];
                }
            }
        }
        $data['features'] = $features;
        $data['is_active'] = $request->has('is_active');

        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'تم التحديث');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'تم الحذف');
    }
}
@extends('layouts.admin')
@section('title', 'رفع صور')
@section('page-title', '📸 رفع صور للخدمة')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6">
    <form action="{{ route('admin.service-images.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-2">الخدمة *</label>
                <select name="service_id" required class="w-full border rounded-lg px-4 py-2">
                    <option value="">-- اختر الخدمة --</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}">{{ $service->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">العنوان (اختياري)</label>
                <input type="text" name="caption" placeholder="مثال: مشروع تجهيز عيادة" class="w-full border rounded-lg px-4 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">الصور (يمكن اختيار عدة صور دفعة واحدة)</label>
                <input type="file" name="images[]" accept="image/*" multiple required class="w-full border rounded-lg px-4 py-2">
                <p class="text-xs text-gray-500 mt-1">الحد الأقصى لكل صورة: 5 ميجا</p>
            </div>
        </div>

        <div class="flex gap-3 mt-6 pt-6 border-t">
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg">💾 رفع الصور</button>
            <a href="{{ route('admin.service-images.index') }}" class="bg-gray-200 px-6 py-2 rounded-lg">إلغاء</a>
        </div>
    </form>
</div>
@endsection
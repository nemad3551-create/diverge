@extends('layouts.admin')
@section('title', 'الخدمات')
@section('page-title', '💼 إدارة الخدمات')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex justify-between">
        <h2 class="text-lg font-bold">جميع الخدمات ({{ $services->total() }})</h2>
        <a href="{{ route('admin.services.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">➕ إضافة خدمة</a>
    </div>

    <table class="w-full">
        <thead class="bg-gray-50">
            <tr class="text-right text-sm">
                <th class="px-6 py-3">الترتيب</th>
                <th class="px-6 py-3">الأيقونة</th>
                <th class="px-6 py-3">العنوان</th>
                <th class="px-6 py-3">الصور</th>
                <th class="px-6 py-3">الحالة</th>
                <th class="px-6 py-3">الإجراءات</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($services as $service)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $service->order }}</td>
                    <td class="px-6 py-4 text-3xl">{{ $service->icon }}</td>
                    <td class="px-6 py-4 font-bold">{{ $service->title }}</td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">{{ $service->images_count }} صورة</span>
                    </td>
                    <td class="px-6 py-4">
                        @if($service->is_active)
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">نشط</span>
                        @else
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">معطل</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="text-blue-600 hover:bg-blue-50 p-2 rounded-lg">👁</a>
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-yellow-600 hover:bg-yellow-50 p-2 rounded-lg">✏️</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" onsubmit="return confirm('متأكد؟');">
                                @csrf @method('DELETE')
                                <button class="text-red-600 hover:bg-red-50 p-2 rounded-lg">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-8">لا توجد خدمات</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
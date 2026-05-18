@extends('layouts.admin')
@section('title', 'الوكالات')
@section('page-title', '🏭 إدارة الوكالات')

@section('content')
<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex justify-between">
        <h2 class="text-lg font-bold">جميع الوكالات ({{ $brands->total() }})</h2>
        <a href="{{ route('admin.brands.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg">➕ إضافة وكالة</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-right text-sm text-gray-600">
                    <th class="px-6 py-3">الترتيب</th>
                    <th class="px-6 py-3">الشعار</th>
                    <th class="px-6 py-3">الاسم</th>
                    <th class="px-6 py-3">الدولة</th>
                    <th class="px-6 py-3">الأقسام</th>
                    <th class="px-6 py-3">الحالة</th>
                    <th class="px-6 py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($brands as $brand)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $brand->order }}</td>
                        <td class="px-6 py-4">
                            <img src="{{ $brand->logo_url }}" class="w-16 h-16 object-contain rounded-lg bg-gray-50 p-1">
                        </td>
                        <td class="px-6 py-4 font-bold">{{ $brand->name }}</td>
                        <td class="px-6 py-4 text-sm">{{ $brand->country }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-700 text-xs px-2 py-1 rounded-full">{{ $brand->sections_count }} قسم</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($brand->is_active)
                                <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">نشط</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">معطل</span>
                            @endif
                            @if($brand->is_featured)
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-2 py-1 rounded-full mr-1">⭐</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="text-yellow-600 hover:bg-yellow-50 p-2 rounded-lg">✏️</a>
                                <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="inline" onsubmit="return confirm('متأكد؟');">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600 hover:bg-red-50 p-2 rounded-lg">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-8">لا توجد وكالات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($brands->hasPages())
        <div class="p-6 border-t">{{ $brands->links() }}</div>
    @endif
</div>
@endsection
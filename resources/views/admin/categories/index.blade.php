@extends('layouts.admin')

@section('title', 'التصنيفات')
@section('page-title', '📂 إدارة التصنيفات')

@section('content')

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-gray-800">جميع التصنيفات ({{ $categories->total() }})</h2>
        <a href="{{ route('admin.categories.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition flex items-center gap-2">
            <span>➕</span> إضافة تصنيف
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-right text-sm text-gray-600">
                    <th class="px-6 py-3 font-medium">#</th>
                    <th class="px-6 py-3 font-medium">الاسم</th>
                    <th class="px-6 py-3 font-medium">الوصف</th>
                    <th class="px-6 py-3 font-medium">عدد المنتجات</th>
                    <th class="px-6 py-3 font-medium">الحالة</th>
                    <th class="px-6 py-3 font-medium">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $category->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">{{ $category->icon }}</span>
                                <span class="font-medium text-gray-800">{{ $category->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($category->description, 50) }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-full">{{ $category->products_count }} منتج</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($category->is_active)
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">نشط</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1 rounded-full">معطل</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}" 
                                   class="text-yellow-600 hover:bg-yellow-50 p-2 rounded-lg transition">✏️</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">لا توجد تصنيفات</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="p-6 border-t">{{ $categories->links() }}</div>
    @endif
</div>

@endsection

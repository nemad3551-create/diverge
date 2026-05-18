@extends('layouts.admin')

@section('title', 'المنتجات')
@section('page-title', '📦 إدارة المنتجات')

@section('content')

<div class="bg-white rounded-xl shadow-sm">
    <div class="p-6 border-b flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-gray-800">جميع المنتجات ({{ $products->total() }})</h2>
        <a href="{{ route('admin.products.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium transition flex items-center gap-2">
            <span>➕</span> إضافة منتج جديد
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="text-right text-sm text-gray-600">
                    <th class="px-6 py-3 font-medium">#</th>
                    <th class="px-6 py-3 font-medium">المنتج</th>
                    <th class="px-6 py-3 font-medium">التصنيف</th>
                    <th class="px-6 py-3 font-medium">السعر</th>
                    <th class="px-6 py-3 font-medium">المخزون</th>
                    <th class="px-6 py-3 font-medium">الحالة</th>
                    <th class="px-6 py-3 font-medium">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $product->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->image_url }}" class="w-12 h-12 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-gray-800">{{ Str::limit($product->name, 35) }}</p>
                                    <p class="text-xs text-gray-500">{{ $product->brand }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->category->name }}</td>
                        <td class="px-6 py-4">
                            @if($product->discount_price)
                                <p class="font-bold text-primary-600">{{ number_format($product->discount_price, 2) }} د.أ</p>
                                <p class="text-xs text-gray-400 line-through">{{ number_format($product->price, 2) }}</p>
                            @else
                                <p class="font-bold text-primary-600">{{ number_format($product->price, 2) }} د.أ</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="{{ $product->stock < 10 ? 'text-red-500 font-bold' : 'text-gray-600' }}">{{ $product->stock }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($product->is_active)
                                <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">نشط</span>
                            @else
                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1 rounded-full">معطل</span>
                            @endif
                            @if($product->is_featured)
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded-full mr-1">⭐ مميز</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" target="_blank" 
                                   class="text-blue-600 hover:bg-blue-50 p-2 rounded-lg transition" title="عرض">
                                    👁
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   class="text-yellow-600 hover:bg-yellow-50 p-2 rounded-lg transition" title="تعديل">
                                    ✏️
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المنتج؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:bg-red-50 p-2 rounded-lg transition" title="حذف">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="text-4xl mb-3">📭</div>
                            <p>لا توجد منتجات بعد</p>
                            <a href="{{ route('admin.products.create') }}" class="inline-block mt-3 text-primary-600 hover:text-primary-700 font-medium">إضافة أول منتج</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="p-6 border-t">
            {{ $products->links() }}
        </div>
    @endif
</div>

@endsection

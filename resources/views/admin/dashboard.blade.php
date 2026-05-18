@extends('layouts.admin')

@section('title', 'الرئيسية')
@section('page-title', '📊 لوحة التحكم الرئيسية')

@section('content')

<!-- ============================================ -->
<!-- 📦 إحصائيات المنتجات                            -->
<!-- ============================================ -->
<div class="mb-6">
    <h3 class="text-sm font-bold text-gray-500 mb-3 uppercase tracking-wider">📦 المنتجات</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي المنتجات</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_products'] }}</h3>
                </div>
                <div class="bg-blue-100 p-3 rounded-full text-3xl">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">المنتجات النشطة</p>
                    <h3 class="text-3xl font-bold text-green-600 mt-2">{{ $stats['active_products'] }}</h3>
                </div>
                <div class="bg-green-100 p-3 rounded-full text-3xl">✅</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">التصنيفات</p>
                    <h3 class="text-3xl font-bold text-purple-600 mt-2">{{ $stats['total_categories'] }}</h3>
                </div>
                <div class="bg-purple-100 p-3 rounded-full text-3xl">📂</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">مخزون منخفض</p>
                    <h3 class="text-3xl font-bold text-red-600 mt-2">{{ $stats['low_stock'] }}</h3>
                </div>
                <div class="bg-red-100 p-3 rounded-full text-3xl">⚠️</div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- 🏭 إحصائيات الوكالات                            -->
<!-- ============================================ -->
<div class="mb-6">
    <h3 class="text-sm font-bold text-gray-500 mb-3 uppercase tracking-wider">🏭 الوكالات والكتالوجات</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي الوكالات</p>
                    <h3 class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['total_brands'] }}</h3>
                </div>
                <div class="bg-indigo-100 p-3 rounded-full text-3xl">🏭</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-teal-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">الوكالات النشطة</p>
                    <h3 class="text-3xl font-bold text-teal-600 mt-2">{{ $stats['active_brands'] }}</h3>
                </div>
                <div class="bg-teal-100 p-3 rounded-full text-3xl">🌟</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي الأقسام</p>
                    <h3 class="text-3xl font-bold text-orange-600 mt-2">{{ $stats['total_sections'] }}</h3>
                </div>
                <div class="bg-orange-100 p-3 rounded-full text-3xl">📑</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">أقسام بـ PDF</p>
                    <h3 class="text-3xl font-bold text-pink-600 mt-2">{{ $stats['sections_with_pdf'] }}</h3>
                </div>
                <div class="bg-pink-100 p-3 rounded-full text-3xl">📄</div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- 💼 إحصائيات الخدمات                             -->
<!-- ============================================ -->
<div class="mb-8">
    <h3 class="text-sm font-bold text-gray-500 mb-3 uppercase tracking-wider">💼 الخدمات</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-cyan-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">إجمالي الخدمات</p>
                    <h3 class="text-3xl font-bold text-cyan-600 mt-2">{{ $stats['total_services'] }}</h3>
                </div>
                <div class="bg-cyan-100 p-3 rounded-full text-3xl">💼</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-emerald-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">الخدمات النشطة</p>
                    <h3 class="text-3xl font-bold text-emerald-600 mt-2">{{ $stats['active_services'] }}</h3>
                </div>
                <div class="bg-emerald-100 p-3 rounded-full text-3xl">✨</div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition border-r-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">صور الخدمات</p>
                    <h3 class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['total_service_images'] }}</h3>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full text-3xl">📸</div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- ⚡ إجراءات سريعة                                -->
<!-- ============================================ -->
<div class="bg-white rounded-xl shadow-sm p-6 mb-8">
    <h2 class="text-lg font-bold text-gray-800 mb-4">⚡ إجراءات سريعة</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <a href="{{ route('admin.products.create') }}" class="bg-primary-50 hover:bg-primary-600 hover:text-white text-primary-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">➕</div>
            <p class="font-bold text-xs">إضافة منتج</p>
        </a>
        <a href="{{ route('admin.categories.create') }}" class="bg-purple-50 hover:bg-purple-600 hover:text-white text-purple-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">📁</div>
            <p class="font-bold text-xs">إضافة تصنيف</p>
        </a>
        <a href="{{ route('admin.brands.create') }}" class="bg-indigo-50 hover:bg-indigo-600 hover:text-white text-indigo-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">🏭</div>
            <p class="font-bold text-xs">إضافة وكالة</p>
        </a>
        <a href="{{ route('admin.brand-sections.create') }}" class="bg-orange-50 hover:bg-orange-600 hover:text-white text-orange-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">📑</div>
            <p class="font-bold text-xs">إضافة قسم</p>
        </a>
        <a href="{{ route('admin.services.create') }}" class="bg-cyan-50 hover:bg-cyan-600 hover:text-white text-cyan-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">💼</div>
            <p class="font-bold text-xs">إضافة خدمة</p>
        </a>
        <a href="{{ route('admin.service-images.create') }}" class="bg-yellow-50 hover:bg-yellow-600 hover:text-white text-yellow-600 p-4 rounded-xl text-center transition hover:-translate-y-1 transform">
            <div class="text-3xl mb-2">📸</div>
            <p class="font-bold text-xs">رفع صور</p>
        </a>
    </div>

    <div class="mt-4 pt-4 border-t">
        <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-2 bg-green-50 hover:bg-green-600 hover:text-white text-green-600 px-6 py-3 rounded-xl transition">
            <span>🌐</span>
            <span class="font-bold">عرض الموقع</span>
        </a>
    </div>
</div>

<!-- ============================================ -->
<!-- 📋 محتوى مقسم: آخر المنتجات + الوكالات         -->
<!-- ============================================ -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <!-- آخر المنتجات -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-gray-800">📦 آخر المنتجات</h2>
            <a href="{{ route('admin.products.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">عرض الكل ←</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b text-right text-sm text-gray-500">
                        <th class="pb-3 font-medium">المنتج</th>
                        <th class="pb-3 font-medium">السعر</th>
                        <th class="pb-3 font-medium">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recentProducts as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" class="w-10 h-10 rounded-lg object-cover">
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ Str::limit($product->name, 25) }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 font-bold text-primary-600 text-sm">{{ number_format($product->final_price, 2) }} د.أ</td>
                            <td class="py-3">
                                @if($product->is_active)
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">نشط</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1 rounded-full">معطل</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-gray-500">لا توجد منتجات بعد</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- آخر الوكالات -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-gray-800">🏭 آخر الوكالات</h2>
            <a href="{{ route('admin.brands.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">عرض الكل ←</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b text-right text-sm text-gray-500">
                        <th class="pb-3 font-medium">الوكالة</th>
                        <th class="pb-3 font-medium">الأقسام</th>
                        <th class="pb-3 font-medium">الحالة</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($recentBrands as $brand)
                        <tr class="hover:bg-gray-50">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    @if($brand->logo)
                                        <img src="{{ $brand->logo_url }}" class="w-10 h-10 rounded-lg object-contain bg-gray-50 p-1">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-xl">🏭</div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-800 text-sm">{{ $brand->name }}</p>
                                        @if($brand->country)
                                            <p class="text-xs text-gray-500">📍 {{ $brand->country }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded-full">{{ $brand->sections_count }} قسم</span>
                            </td>
                            <td class="py-3">
                                @if($brand->is_active)
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded-full">نشط</span>
                                @else
                                    <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-1 rounded-full">معطل</span>
                                @endif
                                @if($brand->is_featured)
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded-full mr-1">⭐</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-gray-500">لا توجد وكالات بعد</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection